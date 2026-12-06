<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * Acesso à tabela produtos (com o nome da categoria via JOIN).
 * Toda consulta filtra por usuario_id: cada usuário só enxerga os próprios dados.
 */
final class Produto
{
    private const SELECT = 'SELECT p.id, p.nome, p.preco, p.quantidade, p.categoria_id,
                                   c.nome AS categoria_nome, p.criado_em, p.atualizado_em
                              FROM produtos p
                              JOIN categorias c ON c.id = p.categoria_id';

    public static function listar(int $usuarioId, string $busca = '', ?int $categoriaId = null): array
    {
        $sql = self::SELECT . ' WHERE p.usuario_id = :usuario_id';
        $parametros = ['usuario_id' => $usuarioId];

        if ($busca !== '') {
            $sql .= ' AND p.nome ILIKE :busca';
            $parametros['busca'] = '%' . addcslashes($busca, '%_\\') . '%';
        }

        if ($categoriaId !== null) {
            $sql .= ' AND p.categoria_id = :categoria_id';
            $parametros['categoria_id'] = $categoriaId;
        }

        $sql .= ' ORDER BY lower(p.nome)';

        $stmt = Database::conexao()->prepare($sql);
        $stmt->execute($parametros);

        return array_map([self::class, 'formatar'], $stmt->fetchAll());
    }

    public static function buscar(int $id, int $usuarioId): ?array
    {
        $stmt = Database::conexao()->prepare(self::SELECT . ' WHERE p.id = :id AND p.usuario_id = :usuario_id');
        $stmt->execute(['id' => $id, 'usuario_id' => $usuarioId]);
        $produto = $stmt->fetch();

        return $produto ? self::formatar($produto) : null;
    }

    public static function criar(int $usuarioId, array $dados): int
    {
        $stmt = Database::conexao()->prepare(
            'INSERT INTO produtos (usuario_id, categoria_id, nome, preco, quantidade)
             VALUES (:usuario_id, :categoria_id, :nome, :preco, :quantidade)
             RETURNING id'
        );
        $stmt->execute([
            'usuario_id' => $usuarioId,
            'categoria_id' => $dados['categoria_id'],
            'nome' => $dados['nome'],
            'preco' => $dados['preco'],
            'quantidade' => $dados['quantidade'],
        ]);

        return (int) $stmt->fetchColumn();
    }

    public static function atualizar(int $id, int $usuarioId, array $dados): bool
    {
        $stmt = Database::conexao()->prepare(
            'UPDATE produtos
                SET categoria_id = :categoria_id, nome = :nome, preco = :preco,
                    quantidade = :quantidade, atualizado_em = now()
              WHERE id = :id AND usuario_id = :usuario_id'
        );
        $stmt->execute([
            'id' => $id,
            'usuario_id' => $usuarioId,
            'categoria_id' => $dados['categoria_id'],
            'nome' => $dados['nome'],
            'preco' => $dados['preco'],
            'quantidade' => $dados['quantidade'],
        ]);

        return $stmt->rowCount() > 0;
    }

    public static function excluir(int $id, int $usuarioId): bool
    {
        $stmt = Database::conexao()->prepare('DELETE FROM produtos WHERE id = :id AND usuario_id = :usuario_id');
        $stmt->execute(['id' => $id, 'usuario_id' => $usuarioId]);

        return $stmt->rowCount() > 0;
    }

    /** Indicadores do painel: quantidade de produtos, unidades, valor e itens zerados. */
    public static function resumo(int $usuarioId): array
    {
        $stmt = Database::conexao()->prepare(
            'SELECT COUNT(*)                                   AS total_produtos,
                    COALESCE(SUM(quantidade), 0)               AS total_unidades,
                    COALESCE(SUM(preco * quantidade), 0)       AS valor_estoque,
                    COUNT(*) FILTER (WHERE quantidade = 0)     AS sem_estoque
               FROM produtos
              WHERE usuario_id = :usuario_id'
        );
        $stmt->execute(['usuario_id' => $usuarioId]);
        $resumo = $stmt->fetch();

        return [
            'total_produtos' => (int) $resumo['total_produtos'],
            'total_unidades' => (int) $resumo['total_unidades'],
            'valor_estoque' => (float) $resumo['valor_estoque'],
            'sem_estoque' => (int) $resumo['sem_estoque'],
        ];
    }

    /** Converte os tipos vindos do banco (o PDO devolve números como texto). */
    private static function formatar(array $produto): array
    {
        $produto['id'] = (int) $produto['id'];
        $produto['categoria_id'] = (int) $produto['categoria_id'];
        $produto['preco'] = (float) $produto['preco'];
        $produto['quantidade'] = (int) $produto['quantidade'];

        return $produto;
    }
}
