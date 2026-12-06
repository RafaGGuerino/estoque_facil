<?php

declare(strict_types=1);

namespace App\Middlewares;

use App\Core\HttpException;
use App\Core\Request;

/**
 * Rotas da API que recebem corpo (POST/PUT) só aceitam JSON (status 415).
 *
 * Isso também protege a API contra CSRF: um formulário de outro site não
 * consegue enviar Content-Type application/json sem passar pelo CORS.
 */
final class ExigirJson implements Middleware
{
    public function executar(Request $request): void
    {
        if (!$request->ehJson()) {
            throw new HttpException(415);
        }
    }
}
