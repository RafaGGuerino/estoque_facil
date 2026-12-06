<?php

declare(strict_types=1);

namespace App\Validations;

/**
 * Regras do produto (as mesmas da versão anterior em Java).
 */
final class ProdutoValidacao
{
    /**
     * @param array{nome: string, categoria_id: string, preco: string, quantidade: string} $dados
     * @return array<string, string>
     */
    public static function validar(array $dados): array
    {
        $erros = [];

        if ($dados['nome'] === '') {
            $erros['nome'] = 'Informe o nome do produto.';
        } elseif (mb_strlen($dados['nome']) > 100) {
            $erros['nome'] = 'O nome deve ter até 100 caracteres.';
        }

        if (!ctype_digit($dados['categoria_id'])) {
            $erros['categoria_id'] = 'Selecione uma categoria.';
        }

        if ($dados['preco'] === '') {
            $erros['preco'] = 'Informe o preço.';
        } elseif (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $dados['preco'])) {
            $erros['preco'] = 'Use um número com até 8 dígitos inteiros e 2 casas decimais (ex.: 24,90).';
        } elseif ((float) $dados['preco'] <= 0) {
            $erros['preco'] = 'O preço deve ser maior que zero.';
        }

        if ($dados['quantidade'] === '') {
            $erros['quantidade'] = 'Informe a quantidade.';
        } elseif (!preg_match('/^\d{1,6}$/', $dados['quantidade'])) {
            $erros['quantidade'] = 'A quantidade deve ser um número inteiro entre 0 e 999999.';
        }

        return $erros;
    }
}
