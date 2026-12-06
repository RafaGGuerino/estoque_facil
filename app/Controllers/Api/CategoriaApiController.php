<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\Request;
use App\Services\AuthService;
use App\Services\CategoriaService;
use App\Validations\ValidacaoException;

/**
 * API REST de categorias (JSON). Usa o mesmo service das telas.
 */
final class CategoriaApiController extends Controller
{
    private CategoriaService $categorias;
    private int $usuarioId;

    public function __construct(Request $request)
    {
        parent::__construct($request);
        $this->categorias = new CategoriaService();
        $this->usuarioId = (int) AuthService::usuarioId();
    }

    /** GET /api/categorias?busca= */
    public function index(): void
    {
        $this->json($this->categorias->listar($this->usuarioId, $this->request->query('busca')));
    }

    /** GET /api/categorias/{id} */
    public function mostrar(int $id): void
    {
        $this->json($this->categorias->buscar($id, $this->usuarioId));
    }

    /** POST /api/categorias */
    public function criar(): void
    {
        try {
            $categoria = $this->categorias->criar($this->usuarioId, $this->dados());
        } catch (ValidacaoException $erro) {
            $this->json(['erro' => 'Dados inválidos.', 'erros' => $erro->erros], 422);
            return;
        }

        header('Location: /api/categorias/' . $categoria['id']);
        $this->json($categoria, 201);
    }

    /** PUT /api/categorias/{id} */
    public function atualizar(int $id): void
    {
        try {
            $categoria = $this->categorias->atualizar($id, $this->usuarioId, $this->dados());
        } catch (ValidacaoException $erro) {
            $this->json(['erro' => 'Dados inválidos.', 'erros' => $erro->erros], 422);
            return;
        }

        $this->json($categoria);
    }

    /** DELETE /api/categorias/{id} */
    public function excluir(int $id): void
    {
        $this->categorias->excluir($id, $this->usuarioId);
        $this->json(null, 204);
    }

    private function dados(): array
    {
        return [
            'nome' => $this->request->texto('nome'),
            'descricao' => $this->request->texto('descricao'),
        ];
    }
}
