<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\HttpException;
use App\Models\Categoria;
use App\Validations\CategoriaValidacao;
use App\Validations\ValidacaoException;

/**
 * Regras de negócio das categorias. Usado pelas telas e pela API.
 */
final class CategoriaService
{
    public function listar(int $usuarioId, string $busca = ''): array
    {
        return Categoria::listar($usuarioId, $busca);
    }

    /** @throws HttpException 404 se a categoria não existir ou for de outro usuário */
    public function buscar(int $id, int $usuarioId): array
    {
        $categoria = Categoria::buscar($id, $usuarioId);

        if ($categoria === null) {
            throw new HttpException(404, 'Categoria não encontrada.');
        }

        return $categoria;
    }

    /** @throws ValidacaoException */
    public function criar(int $usuarioId, array $dados): array
    {
        $dados = $this->normalizar($dados);
        $this->validar($usuarioId, $dados);

        $id = Categoria::criar($usuarioId, $dados);

        return $this->buscar($id, $usuarioId);
    }

    /** @throws ValidacaoException|HttpException */
    public function atualizar(int $id, int $usuarioId, array $dados): array
    {
        $this->buscar($id, $usuarioId);

        $dados = $this->normalizar($dados);
        $this->validar($usuarioId, $dados, $id);

        Categoria::atualizar($id, $usuarioId, $dados);

        return $this->buscar($id, $usuarioId);
    }

    /** @throws HttpException 404 ou 409 (categoria com produtos) */
    public function excluir(int $id, int $usuarioId): void
    {
        $categoria = $this->buscar($id, $usuarioId);

        if ($categoria['total_produtos'] > 0) {
            throw new HttpException(
                409,
                "A categoria \"{$categoria['nome']}\" possui {$categoria['total_produtos']} produto(s). "
                . 'Mova ou exclua os produtos antes de excluí-la.'
            );
        }

        Categoria::excluir($id, $usuarioId);
    }

    private function normalizar(array $dados): array
    {
        $descricao = trim((string) ($dados['descricao'] ?? ''));

        return [
            'nome' => trim((string) ($dados['nome'] ?? '')),
            'descricao' => $descricao === '' ? null : $descricao,
        ];
    }

    private function validar(int $usuarioId, array $dados, ?int $ignorarId = null): void
    {
        $erros = CategoriaValidacao::validar($dados);

        if (!isset($erros['nome']) && Categoria::nomeEmUso($usuarioId, $dados['nome'], $ignorarId)) {
            $erros['nome'] = 'Você já tem uma categoria com este nome.';
        }

        if ($erros !== []) {
            throw new ValidacaoException($erros);
        }
    }
}
