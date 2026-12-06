<?php

declare(strict_types=1);

/*
 * Tabela de rotas da aplicação.
 * @var App\Core\Router $router
 */

use App\Controllers\AuthController;
use App\Controllers\CategoriaController;
use App\Controllers\PainelController;
use App\Controllers\ProdutoController;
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

// CRUD de categorias (PUT e DELETE chegam via campo _method do formulário)
$router->get('/categorias', [CategoriaController::class, 'index'], $logado);
$router->get('/categorias/novo', [CategoriaController::class, 'novo'], $logado);
$router->post('/categorias', [CategoriaController::class, 'salvar'], $logadoFormulario);
$router->get('/categorias/{id}/editar', [CategoriaController::class, 'editar'], $logado);
$router->put('/categorias/{id}', [CategoriaController::class, 'atualizar'], $logadoFormulario);
$router->delete('/categorias/{id}', [CategoriaController::class, 'excluir'], $logadoFormulario);

// CRUD de produtos
$router->get('/produtos', [ProdutoController::class, 'index'], $logado);
$router->get('/produtos/novo', [ProdutoController::class, 'novo'], $logado);
$router->post('/produtos', [ProdutoController::class, 'salvar'], $logadoFormulario);
$router->get('/produtos/{id}/editar', [ProdutoController::class, 'editar'], $logado);
$router->put('/produtos/{id}', [ProdutoController::class, 'atualizar'], $logadoFormulario);
$router->delete('/produtos/{id}', [ProdutoController::class, 'excluir'], $logadoFormulario);
