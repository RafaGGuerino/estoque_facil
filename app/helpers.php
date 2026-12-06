<?php

declare(strict_types=1);

/*
 * Funções auxiliares usadas nas views.
 */

use App\Core\Env;

/**
 * Escapa um valor antes de imprimir no HTML (proteção contra XSS).
 * Toda saída de dados vinda do usuário ou do banco passa por aqui.
 */
function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function nome_app(): string
{
    return Env::get('APP_NAME', 'Estoque Fácil');
}
