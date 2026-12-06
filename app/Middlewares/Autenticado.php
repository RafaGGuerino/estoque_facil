<?php

declare(strict_types=1);

namespace App\Middlewares;

use App\Core\HttpException;
use App\Core\Request;
use App\Core\Session;
use App\Services\AuthService;

/**
 * Protege as rotas que exigem login.
 * Telas: redireciona para /login. API: responde 401 em JSON.
 */
final class Autenticado implements Middleware
{
    public function executar(Request $request): void
    {
        if (AuthService::usuarioId() !== null) {
            return;
        }

        if ($request->ehApi()) {
            throw new HttpException(401);
        }

        Session::flash('erro', 'Faça login para continuar.');
        header('Location: /login', true, 302);
        exit;
    }
}
