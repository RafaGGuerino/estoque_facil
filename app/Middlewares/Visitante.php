<?php

declare(strict_types=1);

namespace App\Middlewares;

use App\Core\Request;
use App\Services\AuthService;

/**
 * Telas de login e cadastro: quem já está logado vai direto para o início.
 */
final class Visitante implements Middleware
{
    public function executar(Request $request): void
    {
        if (AuthService::usuarioId() !== null) {
            header('Location: /', true, 302);
            exit;
        }
    }
}
