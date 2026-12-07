<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Models\Categoria;
use App\Services\AuthService;
use App\Services\ProdutoService;
use App\Validations\ValidacaoException;

/**
 * Telas do CRUD de produtos.
 */
final class ProdutoController extends Controller
{
    private ProdutoService $produtos;
    private int $usuarioId;

    public function __construct(Request $request)
    {
        parent::__construct($request);
        $this->produtos = new ProdutoService();
        $this->usuarioId = (int) AuthService::usuarioId();
    }

    /** GET /produtos?busca=&categoria= */
    public function index(): void
    {
        $busca = $this->request->query('busca');
        $categoria = $this->request->query('categoria');
        $categoriaId = ctype_digit($categoria) ? (int) $categoria : null;

        $this->view('produtos/index', [
            'titulo' => 'Produtos',
            'produtos' => $this->produtos->listar($this->usuarioId, $busca, $categoriaId),
            'categorias' => Categoria::opcoes($this->usuarioId),
            'busca' => $busca,
            'categoriaId' => $categoriaId,
        ]);
    }

    /** GET /produtos/novo */
    public function novo(): void
    {
        if (Categoria::contar($this->usuarioId) === 0) {
            Session::flash('erro', 'Cadastre uma categoria antes de cadastrar produtos.');
            $this->redirecionar('/categorias/novo');
        }

        $categoria = $this->request->query('categoria');

        $this->formulario([
            'nome' => '',
            'categoria_id' => ctype_digit($categoria) ? (int) $categoria : '',
            'preco' => '',
            'quantidade' => '',
        ]);
    }

    /** POST /produtos */
    public function salvar(): void
    {
        $dados = $this->dadosDoFormulario();

        try {
            $this->produtos->criar($this->usuarioId, $dados);
        } catch (ValidacaoException $erro) {
            $this->formulario($dados, null, $erro->erros);
            return;
        }

        Session::flash('sucesso', 'Produto cadastrado com sucesso!');
        $this->redirecionar('/produtos');
    }

    /** GET /produtos/{id}/editar */
    public function editar(int $id): void
    {
        $this->formulario($this->produtos->buscar($id, $this->usuarioId), $id);
    }

    /** PUT /produtos/{id} */
    public function atualizar(int $id): void
    {
        $dados = $this->dadosDoFormulario();

        try {
            $this->produtos->atualizar($id, $this->usuarioId, $dados);
        } catch (ValidacaoException $erro) {
            $this->formulario($dados, $id, $erro->erros);
            return;
        }

        Session::flash('sucesso', 'Produto atualizado com sucesso!');
        $this->redirecionar('/produtos');
    }

    /** DELETE /produtos/{id} */
    public function excluir(int $id): void
    {
        $this->produtos->excluir($id, $this->usuarioId);

        Session::flash('sucesso', 'Produto excluído com sucesso!');
        $this->redirecionar('/produtos');
    }

    private function dadosDoFormulario(): array
    {
        return [
            'nome' => $this->request->texto('nome'),
            'categoria_id' => $this->request->texto('categoria_id'),
            'preco' => $this->request->texto('preco'),
            'quantidade' => $this->request->texto('quantidade'),
        ];
    }

    private function formulario(array $produto, ?int $id = null, array $erros = []): void
    {
        $this->view('produtos/formulario', [
            'titulo' => $id === null ? 'Novo produto' : 'Editar produto',
            'produto' => $produto,
            'categorias' => Categoria::opcoes($this->usuarioId),
            'acao' => $id === null ? '/produtos' : "/produtos/{$id}",
            'metodo' => $id === null ? 'POST' : 'PUT',
            'erros' => $erros,
        ], $erros === [] ? 200 : 422);
    }
}
