<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Session;
use App\Services\AuthService;
use App\Services\CategoriaService;
use App\Validations\ValidacaoException;

/**
 * Telas do CRUD de categorias.
 */
final class CategoriaController extends Controller
{
    private CategoriaService $categorias;
    private int $usuarioId;

    public function __construct(Request $request)
    {
        parent::__construct($request);
        $this->categorias = new CategoriaService();
        $this->usuarioId = (int) AuthService::usuarioId();
    }

    /** GET /categorias */
    public function index(): void
    {
        $busca = $this->request->query('busca');

        $this->view('categorias/index', [
            'titulo' => 'Categorias',
            'categorias' => $this->categorias->listar($this->usuarioId, $busca),
            'busca' => $busca,
        ]);
    }

    /** GET /categorias/novo */
    public function novo(): void
    {
        $this->formulario(['nome' => '', 'descricao' => '']);
    }

    /** POST /categorias */
    public function salvar(): void
    {
        $dados = $this->dadosDoFormulario();

        try {
            $this->categorias->criar($this->usuarioId, $dados);
        } catch (ValidacaoException $erro) {
            $this->formulario($dados, null, $erro->erros);
            return;
        }

        Session::flash('sucesso', 'Categoria cadastrada com sucesso!');
        $this->redirecionar('/categorias');
    }

    /** GET /categorias/{id}/editar */
    public function editar(int $id): void
    {
        $this->formulario($this->categorias->buscar($id, $this->usuarioId), $id);
    }

    /** PUT /categorias/{id} */
    public function atualizar(int $id): void
    {
        $dados = $this->dadosDoFormulario();

        try {
            $this->categorias->atualizar($id, $this->usuarioId, $dados);
        } catch (ValidacaoException $erro) {
            $this->formulario($dados, $id, $erro->erros);
            return;
        }

        Session::flash('sucesso', 'Categoria atualizada com sucesso!');
        $this->redirecionar('/categorias');
    }

    /** DELETE /categorias/{id} */
    public function excluir(int $id): void
    {
        try {
            $this->categorias->excluir($id, $this->usuarioId);
            Session::flash('sucesso', 'Categoria excluída com sucesso!');
        } catch (HttpException $erro) {
            if ($erro->status !== 409) {
                throw $erro;
            }
            Session::flash('erro', $erro->getMessage());
        }

        $this->redirecionar('/categorias');
    }

    private function dadosDoFormulario(): array
    {
        return [
            'nome' => $this->request->texto('nome'),
            'descricao' => $this->request->texto('descricao'),
        ];
    }

    private function formulario(array $categoria, ?int $id = null, array $erros = []): void
    {
        $this->view('categorias/formulario', [
            'titulo' => $id === null ? 'Nova categoria' : 'Editar categoria',
            'categoria' => $categoria,
            'acao' => $id === null ? '/categorias' : "/categorias/{$id}",
            'metodo' => $id === null ? 'POST' : 'PUT',
            'erros' => $erros,
        ], $erros === [] ? 200 : 422);
    }
}
