<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Proteção contra CSRF: cada formulário envia um token secreto guardado
 * na sessão. Um site externo não conhece o token e não consegue forjar
 * um POST em nome do usuário logado.
 */
final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['_csrf'];
    }

    public static function valido(mixed $token): bool
    {
        return is_string($token) && hash_equals(self::token(), $token);
    }
}
