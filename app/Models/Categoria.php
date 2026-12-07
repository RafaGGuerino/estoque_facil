<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * Acesso à tabela categorias.
 * Toda consulta filtra por usuario_id: cada usuário só enxerga os próprios dados.
 */
final class Categoria
{
    public static function listar(int $usuarioId, string $busca = ''): array
    {
        $sql = 'SELECT c.id, c.nome, c.descricao, c.criado_em, COUNT(p.id) AS total_produtos
                  FROM categorias c
                  LEFT JOIN produtos p ON p.categoria_id = c.id
                 WHERE c.usuario_id = :usuario_id';
        $parametros = ['usuario_id' => $usuarioId];

        if ($busca !== '') {
            $sql .= ' AND c.nome ILIKE :busca';
            $parametros['busca'] = '%' . addcslashes($busca, '%_\\') . '%';
        }

        $sql .= ' GROUP BY c.id ORDER BY lower(c.nome)';

        $stmt = Database::conexao()->prepare($sql);
        $stmt->execute($parametros);

        return array_map([self::class, 'formatar'], $stmt->fetchAll());
    }

    /** Lista simples (id e nome) para o campo de seleção do formulário de produtos. */
    public static function opcoes(int $usuarioId): array
    {
        $stmt = Database::conexao()->prepare(
            'SELECT id, nome FROM categorias WHERE usuario_id = :usuario_id ORDER BY lower(nome)'
        );
        $stmt->execute(['usuario_id' => $usuarioId]);

        return $stmt->fetchAll();
    }

    public static function contar(int $usuarioId): int
    {
        $stmt = Database::conexao()->prepare('SELECT COUNT(*) FROM categorias WHERE usuario_id = :usuario_id');
        $stmt->execute(['usuario_id' => $usuarioId]);

        return (int) $stmt->fetchColumn();
    }

    public static function buscar(int $id, int $usuarioId): ?array
    {
        $stmt = Database::conexao()->prepare(
            'SELECT c.id, c.nome, c.descricao, c.criado_em,
                    (SELECT COUNT(*) FROM produtos p WHERE p.categoria_id = c.id) AS total_produtos
               FROM categorias c
              WHERE c.id = :id AND c.usuario_id = :usuario_id'
        );
        $stmt->execute(['id' => $id, 'usuario_id' => $usuarioId]);
        $categoria = $stmt->fetch();

        return $categoria ? self::formatar($categoria) : null;
    }

    public static function nomeEmUso(int $usuarioId, string $nome, ?int $ignorarId = null): bool
    {
        $stmt = Database::conexao()->prepare(
            'SELECT 1 FROM categorias
              WHERE usuario_id = :usuario_id AND lower(nome) = lower(:nome) AND id <> :ignorar_id'
        );
        $stmt->execute([
            'usuario_id' => $usuarioId,
            'nome' => $nome,
            'ignorar_id' => $ignorarId ?? 0,
        ]);

        return $stmt->fetchColumn() !== false;
    }

    public static function criar(int $usuarioId, array $dados): int
    {
        $stmt = Database::conexao()->prepare(
            'INSERT INTO categorias (usuario_id, nome, descricao)
             VALUES (:usuario_id, :nome, :descricao)
             RETURNING id'
        );
        $stmt->execute([
            'usuario_id' => $usuarioId,
            'nome' => $dados['nome'],
            'descricao' => $dados['descricao'],
        ]);

        return (int) $stmt->fetchColumn();
    }

    public static function atualizar(int $id, int $usuarioId, array $dados): bool
    {
        $stmt = Database::conexao()->prepare(
            'UPDATE categorias
                SET nome = :nome, descricao = :descricao, atualizado_em = now()
              WHERE id = :id AND usuario_id = :usuario_id'
        );
        $stmt->execute([
            'id' => $id,
            'usuario_id' => $usuarioId,
            'nome' => $dados['nome'],
            'descricao' => $dados['descricao'],
        ]);

        return $stmt->rowCount() > 0;
    }

    public static function excluir(int $id, int $usuarioId): bool
    {
        $stmt = Database::conexao()->prepare(
            'DELETE FROM categorias WHERE id = :id AND usuario_id = :usuario_id'
        );
        $stmt->execute(['id' => $id, 'usuario_id' => $usuarioId]);

        return $stmt->rowCount() > 0;
    }

    /** Converte os tipos vindos do banco (o PDO devolve números como texto). */
    private static function formatar(array $categoria): array
    {
        $categoria['id'] = (int) $categoria['id'];
        $categoria['total_produtos'] = (int) $categoria['total_produtos'];

        return $categoria;
    }
}
