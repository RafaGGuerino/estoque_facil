<?php

declare(strict_types=1);

/*
 * Funções auxiliares usadas nas views.
 */

use App\Core\Csrf;
use App\Core\Env;
use App\Core\Session;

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

/** Campo oculto com o token CSRF; obrigatório em todo formulário POST. */
function csrf_campo(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(Csrf::token()) . '">';
}

/** Campo oculto que transforma o POST do formulário em PUT ou DELETE. */
function metodo_campo(string $metodo): string
{
    return '<input type="hidden" name="_method" value="' . e(strtoupper($metodo)) . '">';
}

/** Lê (e apaga) uma mensagem guardada antes de um redirecionamento. */
function flash(string $chave): ?string
{
    $valor = Session::pegarFlash($chave);

    return is_string($valor) ? $valor : null;
}

/** Mensagem de erro de um campo do formulário, já formatada. */
function erro_campo(array $erros, string $campo): string
{
    if (!isset($erros[$campo])) {
        return '';
    }

    return '<p id="' . e($campo) . '-erro" class="field-error">' . e($erros[$campo]) . '</p>';
}

/** Marca o item do menu correspondente à página atual. */
function menu_ativo(string $prefixo): string
{
    $caminho = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $ativo = $prefixo === '/' ? $caminho === '/' : str_starts_with($caminho, $prefixo);

    return $ativo ? ' class="active" aria-current="page"' : '';
}

/** Formata um valor em reais: 1234.5 -> "R$ 1.234,50". */
function moeda(float|int|string $valor): string
{
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}
