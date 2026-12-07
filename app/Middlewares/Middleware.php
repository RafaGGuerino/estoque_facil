<?php

declare(strict_types=1);

namespace App\Middlewares;

use App\Core\Request;

/**
 * Executado pelo Router antes do controller. Para interromper a
 * requisição, o middleware lança uma HttpException ou redireciona.
 */
interface Middleware
{
    public function executar(Request $request): void;
}
