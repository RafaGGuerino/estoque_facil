<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Roteador: associa método HTTP + caminho a um método de controller.
 *
 * Exemplo: $router->get('/produtos/{id}/editar', [ProdutoController::class, 'editar']);
 * Parâmetros entre chaves aceitam apenas números e são passados ao controller.
 */
final class Router
{
    /** @var list<array{metodo: string, regex: string, acao: array{0: class-string, 1: string}, middlewares: list<class-string>}> */
    private array $rotas = [];

    public function get(string $caminho, array $acao, array $middlewares = []): void
    {
        $this->adicionar('GET', $caminho, $acao, $middlewares);
    }

    public function post(string $caminho, array $acao, array $middlewares = []): void
    {
        $this->adicionar('POST', $caminho, $acao, $middlewares);
    }

    public function put(string $caminho, array $acao, array $middlewares = []): void
    {
        $this->adicionar('PUT', $caminho, $acao, $middlewares);
    }

    public function delete(string $caminho, array $acao, array $middlewares = []): void
    {
        $this->adicionar('DELETE', $caminho, $acao, $middlewares);
    }

    private function adicionar(string $metodo, string $caminho, array $acao, array $middlewares): void
    {
        $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>\d+)', $caminho) . '$#';

        $this->rotas[] = [
            'metodo' => $metodo,
            'regex' => $regex,
            'acao' => $acao,
            'middlewares' => $middlewares,
        ];
    }

    public function despachar(Request $request): void
    {
        $metodo = $request->metodo();
        $caminho = $request->caminho();
        $caminhoExiste = false;

        foreach ($this->rotas as $rota) {
            if (!preg_match($rota['regex'], $caminho, $encontrados)) {
                continue;
            }

            $caminhoExiste = true;
            if ($rota['metodo'] !== $metodo) {
                continue;
            }

            // Middlewares rodam antes do controller (ex.: exigir login, validar CSRF).
            foreach ($rota['middlewares'] as $middleware) {
                (new $middleware())->executar($request);
            }

            $parametros = array_map(
                'intval',
                array_values(array_filter($encontrados, 'is_string', ARRAY_FILTER_USE_KEY))
            );

            [$classe, $acao] = $rota['acao'];
            (new $classe($request))->$acao(...$parametros);

            return;
        }

        throw new HttpException($caminhoExiste ? 405 : 404);
    }
}
