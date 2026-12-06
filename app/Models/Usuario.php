<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * Acesso à tabela usuarios. Todas as consultas usam prepared statements.
 */
final class Usuario
{
    public static function buscarPorEmail(string $email): ?array
    {
        $stmt = Database::conexao()->prepare(
            'SELECT id, nome, email, senha_hash FROM usuarios WHERE email = :email'
        );
        $stmt->execute(['email' => $email]);

        return $stmt->fetch() ?: null;
    }

    public static function buscarPorId(int $id): ?array
    {
        $stmt = Database::conexao()->prepare(
            'SELECT id, nome, email, criado_em FROM usuarios WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    public static function emailExiste(string $email): bool
    {
        $stmt = Database::conexao()->prepare('SELECT 1 FROM usuarios WHERE email = :email');
        $stmt->execute(['email' => $email]);

        return $stmt->fetchColumn() !== false;
    }

    public static function criar(string $nome, string $email, string $senhaHash): int
    {
        $stmt = Database::conexao()->prepare(
            'INSERT INTO usuarios (nome, email, senha_hash)
             VALUES (:nome, :email, :senha_hash)
             RETURNING id'
        );
        $stmt->execute([
            'nome' => $nome,
            'email' => $email,
            'senha_hash' => $senhaHash,
        ]);

        return (int) $stmt->fetchColumn();
    }
}
