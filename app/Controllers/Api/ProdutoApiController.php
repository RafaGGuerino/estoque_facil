<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\Request;
use App\Services\AuthService;
use App\Services\ProdutoService;
use App\Validations\ValidacaoException;

/**
 * API REST de produtos (JSON). Usa o mesmo service das telas.
 */
final class ProdutoApiController extends Controller
{
    private ProdutoService $produtos;
    private int $usuarioId;

    public function __construct(Request $request)
    {
        parent::__construct($request);
        $this->produtos = new ProdutoService();
        $this->usuarioId = (int) AuthService::usuarioId();
    }

    /** GET /api/produtos?busca=&categoria_id= */
    public function index(): void
    {
        $categoria = $this->request->query('categoria_id');

        $this->json($this->produtos->listar(
            $this->usuarioId,
            $this->request->query('busca'),
            ctype_digit($categoria) ? (int) $categoria : null
        ));
    }

    /** GET /api/produtos/{id} */
    public function mostrar(int $id): void
    {
        $this->json($this->produtos->buscar($id, $this->usuarioId));
    }

    /** POST /api/produtos */
    public function criar(): void
    {
        try {
            $produto = $this->produtos->criar($this->usuarioId, $this->dados());
        } catch (ValidacaoException $erro) {
            $this->json(['erro' => 'Dados inválidos.', 'erros' => $erro->erros], 422);
            return;
        }

        header('Location: /api/produtos/' . $produto['id']);
        $this->json($produto, 201);
    }

    /** PUT /api/produtos/{id} — substitui todos os campos do produto */
    public function atualizar(int $id): void
    {
        try {
            $produto = $this->produtos->atualizar($id, $this->usuarioId, $this->dados());
        } catch (ValidacaoException $erro) {
            $this->json(['erro' => 'Dados inválidos.', 'erros' => $erro->erros], 422);
            return;
        }

        $this->json($produto);
    }

    /** DELETE /api/produtos/{id} */
    public function excluir(int $id): void
    {
        $this->produtos->excluir($id, $this->usuarioId);
        $this->json(null, 204);
    }

    private function dados(): array
    {
        return [
            'nome' => $this->request->texto('nome'),
            'categoria_id' => $this->request->texto('categoria_id'),
            'preco' => $this->request->texto('preco'),
            'quantidade' => $this->request->texto('quantidade'),
        ];
    }
}
