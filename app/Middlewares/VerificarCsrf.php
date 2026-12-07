<?php

declare(strict_types=1);

namespace App\Middlewares;

use App\Core\Csrf;
use App\Core\HttpException;
use App\Core\Request;

/**
 * Recusa formulários sem o token CSRF da sessão (status 403).
 *
 * Não usa o 419 do Laravel: ele não é um código HTTP oficial e o Apache
 * troca status desconhecidos por 500.
 */
final class VerificarCsrf implements Middleware
{
    public function executar(Request $request): void
    {
        if (!Csrf::valido($_POST['_csrf'] ?? null)) {
            throw new HttpException(403, 'Sua sessão expirou. Recarregue a página e tente novamente.');
        }
    }
}
