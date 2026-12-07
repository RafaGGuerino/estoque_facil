<?php

declare(strict_types=1);

namespace App\Core;

use SessionHandlerInterface;
use SessionUpdateTimestampHandlerInterface;

/**
 * Guarda as sessões do PHP na tabela sessoes do PostgreSQL.
 *
 * O padrão do PHP é salvar a sessão em arquivo. Na Vercel o container roda
 * como função: pode haver várias instâncias e elas são desligadas quando
 * ficam paradas, então um arquivo salvo em uma não existe na outra e o
 * usuário perderia o login. Com o banco, todas as instâncias veem a mesma sessão.
 *
 * O PHP chama estes métodos sozinho depois de session_set_save_handler().
 */
final class SessaoBanco implements SessionHandlerInterface, SessionUpdateTimestampHandlerInterface
{
    private int $duracaoSegundos;

    public function __construct()
    {
        $this->duracaoSegundos = (int) ini_get('session.gc_maxlifetime') ?: 7200;
    }

    public function open(string $path, string $name): bool
    {
        return true;
    }

    public function close(): bool
    {
        return true;
    }

    /** Devolve o conteúdo serializado da sessão ('' se não existir ou tiver expirado). */
    public function read(string $id): string|false
    {
        $stmt = Database::conexao()->prepare(
            'SELECT dados FROM sessoes WHERE id = :id AND expira_em > now()'
        );
        $stmt->execute(['id' => $id]);
        $dados = $stmt->fetchColumn();

        return $dados === false ? '' : (string) base64_decode((string) $dados);
    }

    /** Cria ou atualiza a sessão (INSERT ... ON CONFLICT = "upsert"). */
    public function write(string $id, string $data): bool
    {
        // Sessão vazia (visitante que não fez nada) não precisa ocupar o banco.
        if ($data === '') {
            return $this->destroy($id);
        }

        $stmt = Database::conexao()->prepare(
            "INSERT INTO sessoes (id, dados, expira_em, atualizado_em)
             VALUES (:id, :dados, now() + make_interval(secs => :duracao), now())
             ON CONFLICT (id) DO UPDATE
                SET dados = EXCLUDED.dados,
                    expira_em = EXCLUDED.expira_em,
                    atualizado_em = now()"
        );

        // base64 evita problemas com bytes especiais da serialização do PHP.
        return $stmt->execute([
            'id' => $id,
            'dados' => base64_encode($data),
            'duracao' => $this->duracaoSegundos,
        ]);
    }

    public function destroy(string $id): bool
    {
        $stmt = Database::conexao()->prepare('DELETE FROM sessoes WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }

    /** Limpeza periódica das sessões expiradas (o PHP chama de vez em quando). */
    public function gc(int $max_lifetime): int|false
    {
        return Database::conexao()->exec('DELETE FROM sessoes WHERE expira_em < now()');
    }

    /**
     * Modo estrito: o PHP só aceita um ID de sessão que exista no banco.
     * Um ID inventado por um atacante é descartado e um novo é gerado.
     */
    public function validateId(string $id): bool
    {
        $stmt = Database::conexao()->prepare(
            'SELECT 1 FROM sessoes WHERE id = :id AND expira_em > now()'
        );
        $stmt->execute(['id' => $id]);

        return $stmt->fetchColumn() !== false;
    }

    /** Sessão lida mas não alterada: só renova a validade. */
    public function updateTimestamp(string $id, string $data): bool
    {
        $stmt = Database::conexao()->prepare(
            'UPDATE sessoes SET expira_em = now() + make_interval(secs => :duracao), atualizado_em = now()
              WHERE id = :id'
        );

        return $stmt->execute(['id' => $id, 'duracao' => $this->duracaoSegundos]);
    }
}
