<?php

declare(strict_types=1);

namespace App\Validations;

final class CategoriaValidacao
{
    /**
     * @param array{nome: string, descricao: ?string} $dados
     * @return array<string, string>
     */
    public static function validar(array $dados): array
    {
        $erros = [];

        if ($dados['nome'] === '') {
            $erros['nome'] = 'Informe o nome da categoria.';
        } elseif (mb_strlen($dados['nome']) > 60) {
            $erros['nome'] = 'O nome deve ter até 60 caracteres.';
        }

        if ($dados['descricao'] !== null && mb_strlen($dados['descricao']) > 255) {
            $erros['descricao'] = 'A descrição deve ter até 255 caracteres.';
        }

        return $erros;
    }
}
