<?php

declare(strict_types=1);

/*
 * Front controller: toda requisição passa por aqui (ver public/.htaccess).
 * Fluxo: Request -> Router -> Middlewares -> Controller -> Model/Service -> View
 */

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\CabecalhosSeguranca;
use App\Core\Env;
use App\Core\Erros;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Router;
use App\Core\Session;

$request = new Request();
CabecalhosSeguranca::enviar($request->ehHttps());

$router = new Router();
require BASE_PATH . '/config/routes.php';

try {
    // A sessão fica no banco; por isso inicia dentro do try (se o banco cair,
    // o usuário vê a página de erro). O /health não precisa de sessão.
    if ($request->caminho() !== '/health') {
        Session::iniciar($request->ehHttps());
    }

    $router->despachar($request);
} catch (HttpException $erro) {
    Erros::responder($request, $erro->status, $erro->getMessage());
} catch (Throwable $erro) {
    // O detalhe técnico vai para o log do servidor; o usuário vê uma mensagem genérica.
    error_log((string) $erro);
    $mensagem = Env::bool('APP_DEBUG') ? $erro->getMessage() : HttpException::mensagemPadrao(500);
    Erros::responder($request, 500, $mensagem);
}
