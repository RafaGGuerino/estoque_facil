<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Services\AuthService;

/**
 * Página inicial do usuário logado.
 */
final class PainelController extends Controller
{
    /** GET / */
    public function index(): void
    {
        $this->view('painel/index', [
            'titulo' => 'Início',
            'nome' => AuthService::usuarioNome(),
        ]);
    }
}
