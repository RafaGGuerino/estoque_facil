<?php

declare(strict_types=1);

/*
 * Tabela de rotas da aplicação.
 * @var App\Core\Router $router
 */

use App\Controllers\AuthController;
use App\Controllers\PainelController;
use App\Controllers\SistemaController;
use App\Middlewares\Autenticado;
use App\Middlewares\VerificarCsrf;
use App\Middlewares\Visitante;

// Grupos de middlewares reutilizados abaixo.
$visitante = [Visitante::class];
$visitanteFormulario = [Visitante::class, VerificarCsrf::class];
$logado = [Autenticado::class];
$logadoFormulario = [Autenticado::class, VerificarCsrf::class];

// Verificação de saúde: confirma que a aplicação e o banco em nuvem respondem.
$router->get('/health', [SistemaController::class, 'health']);

// Autenticação
$router->get('/login', [AuthController::class, 'formLogin'], $visitante);
$router->post('/login', [AuthController::class, 'login'], $visitanteFormulario);
$router->get('/cadastro', [AuthController::class, 'formCadastro'], $visitante);
$router->post('/cadastro', [AuthController::class, 'cadastrar'], $visitanteFormulario);
$router->post('/logout', [AuthController::class, 'logout'], $logadoFormulario);

// Área logada
$router->get('/', [PainelController::class, 'index'], $logado);
