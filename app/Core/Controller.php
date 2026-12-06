<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Classe base dos controllers: devolve HTML, JSON ou redirecionamentos.
 */
abstract class Controller
{
    public function __construct(protected Request $request)
    {
    }

    protected function view(string $view, array $dados = [], int $status = 200, ?string $layout = 'layouts/app'): void
    {
        http_response_code($status);
        header('Content-Type: text/html; charset=UTF-8');
        echo View::renderizar($view, $dados, $layout);
    }

    protected function json(mixed $dados, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');

        if ($status !== 204) {
            echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION);
        }
    }

    protected function redirecionar(string $url): never
    {
        header('Location: ' . $url, true, 302);
        exit;
    }
}
