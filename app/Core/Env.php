<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Lê variáveis de ambiente.
 *
 * Em produção (Vercel) as variáveis são definidas nas configurações do projeto.
 * Localmente podem vir do arquivo .env, que nunca é versionado.
 */
final class Env
{
    public static function carregar(string $arquivo): void
    {
        if (!is_file($arquivo)) {
            return;
        }

        $linhas = file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];

        foreach ($linhas as $linha) {
            $linha = trim($linha);
            if ($linha === '' || str_starts_with($linha, '#') || !str_contains($linha, '=')) {
                continue;
            }

            [$chave, $valor] = explode('=', $linha, 2);
            $chave = trim($chave);
            $valor = trim($valor, " \t\"'");

            // Variáveis já definidas no ambiente têm prioridade sobre o .env.
            if (getenv($chave) === false) {
                putenv("{$chave}={$valor}");
                $_ENV[$chave] = $valor;
            }
        }
    }

    public static function get(string $chave, ?string $padrao = null): ?string
    {
        $valor = $_ENV[$chave] ?? getenv($chave);

        if ($valor === false || $valor === '') {
            return $padrao;
        }

        return (string) $valor;
    }

    public static function bool(string $chave, bool $padrao = false): bool
    {
        $valor = self::get($chave);

        if ($valor === null) {
            return $padrao;
        }

        return in_array(strtolower($valor), ['1', 'true', 'on', 'yes', 'sim'], true);
    }
}
