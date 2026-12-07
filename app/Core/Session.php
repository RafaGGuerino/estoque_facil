<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Encapsula a sessão PHP: login, mensagens flash e dados de formulário.
 */
final class Session
{
    public static function iniciar(bool $https): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        // Modo estrito: IDs de sessão desconhecidos são trocados por um novo
        // (impede fixação de sessão), independentemente do php.ini do servidor.
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');

        // Sessões no PostgreSQL em vez de arquivos (ver SessaoBanco).
        session_set_save_handler(new SessaoBanco(), true);
        session_name('estoque_sessao');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $https,   // cookie só trafega por HTTPS em produção
            'httponly' => true,   // JavaScript não lê o cookie (mitiga XSS)
            'samesite' => 'Lax',  // não é enviado em POST de outros sites
        ]);
        session_start();
    }

    public static function get(string $chave, mixed $padrao = null): mixed
    {
        return $_SESSION[$chave] ?? $padrao;
    }

    public static function set(string $chave, mixed $valor): void
    {
        $_SESSION[$chave] = $valor;
    }

    public static function remover(string $chave): void
    {
        unset($_SESSION[$chave]);
    }

    /** Guarda um valor que só existe até a próxima leitura (após um redirect). */
    public static function flash(string $chave, mixed $valor): void
    {
        $_SESSION['_flash'][$chave] = $valor;
    }

    public static function pegarFlash(string $chave, mixed $padrao = null): mixed
    {
        $valor = $_SESSION['_flash'][$chave] ?? $padrao;
        unset($_SESSION['_flash'][$chave]);

        return $valor;
    }

    /** Gera um novo ID de sessão (evita fixação de sessão após o login). */
    public static function regenerar(): void
    {
        session_regenerate_id(true);
    }

    public static function destruir(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 3600,
                'path' => $params['path'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'],
            ]);
        }

        session_destroy();
    }
}
