<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Cabeçalhos HTTP de segurança enviados em todas as respostas do PHP.
 */
final class CabecalhosSeguranca
{
    public static function enviar(bool $https): void
    {
        // CSP: o navegador só executa scripts e estilos vindos do próprio site.
        // Mesmo que um <script> injetado escapasse do e(), ele não rodaria.
        header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; "
            . "img-src 'self' data:; form-action 'self'; frame-ancestors 'none'; base-uri 'self'");

        // Impede que o site seja aberto dentro de um iframe (clickjacking).
        header('X-Frame-Options: DENY');
        // O navegador não tenta "adivinhar" o tipo do arquivo.
        header('X-Content-Type-Options: nosniff');
        header('Referrer-Policy: same-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');

        if ($https) {
            // Depois do primeiro acesso, o navegador só usa HTTPS neste domínio.
            header('Strict-Transport-Security: max-age=31536000');
        }
    }
}
