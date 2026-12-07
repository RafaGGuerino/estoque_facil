<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Categoria;
use App\Models\Produto;
use App\Services\AuthService;

/**
 * Página inicial do usuário logado, com indicadores do estoque.
 */
final class PainelController extends Controller
{
    /** GET / */
    public function index(): void
    {
        $usuarioId = (int) AuthService::usuarioId();

        $this->view('painel/index', [
            'titulo' => 'Início',
            'nome' => AuthService::usuarioNome(),
            'resumo' => Produto::resumo($usuarioId),
            'totalCategorias' => Categoria::contar($usuarioId),
        ]);
    }
}
