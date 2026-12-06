<?php

declare(strict_types=1);

/*
 * Tabela de rotas da aplicação.
 * @var App\Core\Router $router
 */

use App\Controllers\SistemaController;

// Verificação de saúde: confirma que a aplicação e o banco em nuvem respondem.
$router->get('/health', [SistemaController::class, 'health']);
