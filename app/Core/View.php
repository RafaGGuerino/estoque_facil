<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Renderiza os templates PHP de app/Views dentro de um layout.
 */
final class View
{
    public static function renderizar(string $view, array $dados = [], ?string $layout = 'layouts/app'): string
    {
        $conteudo = self::incluir($view, $dados);

        if ($layout === null) {
            return $conteudo;
        }

        return self::incluir($layout, $dados + ['conteudo' => $conteudo]);
    }

    private static function incluir(string $view, array $dados): string
    {
        $arquivo = BASE_PATH . '/app/Views/' . $view . '.php';

        if (!is_file($arquivo)) {
            throw new \RuntimeException("View não encontrada: {$view}");
        }

        // Função isolada: o template só enxerga as variáveis de $dados.
        $renderizar = static function (string $__arquivo, array $__dados): string {
            extract($__dados, EXTR_SKIP);
            ob_start();
            require $__arquivo;
            return (string) ob_get_clean();
        };

        return $renderizar($arquivo, $dados);
    }
}
