<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\HttpException;
use App\Models\Categoria;
use App\Models\Produto;
use App\Validations\ProdutoValidacao;
use App\Validations\ValidacaoException;

/**
 * Regras de negócio dos produtos. Usado pelas telas e pela API.
 */
final class ProdutoService
{
    public function listar(int $usuarioId, string $busca = '', ?int $categoriaId = null): array
    {
        return Produto::listar($usuarioId, $busca, $categoriaId);
    }

    /** @throws HttpException 404 se o produto não existir ou for de outro usuário */
    public function buscar(int $id, int $usuarioId): array
    {
        $produto = Produto::buscar($id, $usuarioId);

        if ($produto === null) {
            throw new HttpException(404, 'Produto não encontrado.');
        }

        return $produto;
    }

    /** @throws ValidacaoException */
    public function criar(int $usuarioId, array $dados): array
    {
        $dados = $this->validar($usuarioId, $dados);

        $id = Produto::criar($usuarioId, $dados);

        return $this->buscar($id, $usuarioId);
    }

    /** @throws ValidacaoException|HttpException */
    public function atualizar(int $id, int $usuarioId, array $dados): array
    {
        $this->buscar($id, $usuarioId);

        $dados = $this->validar($usuarioId, $dados);
        Produto::atualizar($id, $usuarioId, $dados);

        return $this->buscar($id, $usuarioId);
    }

    /** @throws HttpException */
    public function excluir(int $id, int $usuarioId): void
    {
        $this->buscar($id, $usuarioId);
        Produto::excluir($id, $usuarioId);
    }

    /**
     * Normaliza, valida e devolve os dados prontos para gravar.
     *
     * @throws ValidacaoException
     */
    private function validar(int $usuarioId, array $dados): array
    {
        $normalizado = [
            'nome' => trim((string) ($dados['nome'] ?? '')),
            'categoria_id' => trim((string) ($dados['categoria_id'] ?? '')),
            // Aceita "24,90" (formato brasileiro) e "24.90".
            'preco' => str_replace(',', '.', trim((string) ($dados['preco'] ?? ''))),
            'quantidade' => trim((string) ($dados['quantidade'] ?? '')),
        ];

        $erros = ProdutoValidacao::validar($normalizado);

        // A categoria precisa existir e pertencer ao usuário logado.
        if (!isset($erros['categoria_id']) && Categoria::buscar((int) $normalizado['categoria_id'], $usuarioId) === null) {
            $erros['categoria_id'] = 'Categoria inválida.';
        }

        if ($erros !== []) {
            throw new ValidacaoException($erros);
        }

        return [
            'nome' => $normalizado['nome'],
            'categoria_id' => (int) $normalizado['categoria_id'],
            'preco' => $normalizado['preco'],
            'quantidade' => (int) $normalizado['quantidade'],
        ];
    }
}
