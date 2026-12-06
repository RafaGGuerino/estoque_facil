<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Monta a resposta de erro: JSON para a API, página HTML para as telas.
 */
final class Erros
{
    public static function responder(Request $request, int $status, string $mensagem): void
    {
        if (headers_sent()) {
            return;
        }

        http_response_code($status);

        if ($request->ehApi()) {
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode(['erro' => $mensagem], JSON_UNESCAPED_UNICODE);
            return;
        }

        header('Content-Type: text/html; charset=UTF-8');
        echo View::renderizar('erros/erro', [
            'titulo' => 'Erro ' . $status,
            'status' => $status,
            'mensagem' => $mensagem,
        ], 'layouts/simples');
    }
}
