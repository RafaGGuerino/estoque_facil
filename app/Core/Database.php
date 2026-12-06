<?php

declare(strict_types=1);

namespace App\Core;

use PDO;

/**
 * Conexão única (singleton) com o PostgreSQL via PDO.
 *
 * Aceita DATABASE_URL (formato do Supabase/Neon) ou as variáveis
 * DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASSWORD e DB_SSLMODE.
 */
final class Database
{
    private static ?PDO $conexao = null;

    public static function conexao(): PDO
    {
        if (self::$conexao === null) {
            $config = self::configuracao();

            $dsn = sprintf(
                'pgsql:host=%s;port=%d;dbname=%s;sslmode=%s;connect_timeout=10',
                $config['host'],
                $config['porta'],
                $config['banco'],
                $config['sslmode']
            );

            self::$conexao = new PDO($dsn, $config['usuario'], $config['senha'], [
                // Erros de SQL viram exceções (tratadas no front controller).
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                // Prepared statements reais no servidor: os valores nunca são
                // concatenados no SQL, o que impede SQL Injection.
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }

        return self::$conexao;
    }

    /**
     * @return array{host: string, porta: int, banco: string, usuario: string, senha: string, sslmode: string}
     */
    private static function configuracao(): array
    {
        $url = Env::get('DATABASE_URL');

        if ($url !== null) {
            $partes = parse_url($url);
            if ($partes === false || !isset($partes['host'])) {
                throw new \RuntimeException('DATABASE_URL inválida.');
            }
            parse_str($partes['query'] ?? '', $query);

            return [
                'host' => $partes['host'],
                'porta' => (int) ($partes['port'] ?? 5432),
                'banco' => ltrim($partes['path'] ?? '/postgres', '/'),
                'usuario' => rawurldecode($partes['user'] ?? ''),
                'senha' => rawurldecode($partes['pass'] ?? ''),
                'sslmode' => (string) ($query['sslmode'] ?? 'require'),
            ];
        }

        return [
            'host' => Env::get('DB_HOST', 'localhost'),
            'porta' => (int) Env::get('DB_PORT', '5432'),
            'banco' => Env::get('DB_NAME', 'estoque_facil'),
            'usuario' => Env::get('DB_USER', 'postgres'),
            'senha' => Env::get('DB_PASSWORD', ''),
            'sslmode' => Env::get('DB_SSLMODE', 'require'),
        ];
    }
}
