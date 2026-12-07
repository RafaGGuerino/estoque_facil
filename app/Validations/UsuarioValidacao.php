<?php

declare(strict_types=1);

namespace App\Validations;

/**
 * Regras do cadastro de usuário (repetidas no HTML para validar no navegador).
 */
final class UsuarioValidacao
{
    /**
     * @param array{nome: string, email: string, senha: string, senha_confirmacao: string} $dados
     * @return array<string, string>
     */
    public static function validarCadastro(array $dados): array
    {
        $erros = [];

        if ($dados['nome'] === '') {
            $erros['nome'] = 'Informe seu nome.';
        } elseif (mb_strlen($dados['nome']) > 100) {
            $erros['nome'] = 'O nome deve ter até 100 caracteres.';
        }

        if ($dados['email'] === '') {
            $erros['email'] = 'Informe seu e-mail.';
        } elseif (mb_strlen($dados['email']) > 150 || filter_var($dados['email'], FILTER_VALIDATE_EMAIL) === false) {
            $erros['email'] = 'Informe um e-mail válido.';
        }

        // bcrypt considera só os primeiros 72 bytes da senha.
        if (mb_strlen($dados['senha']) < 8) {
            $erros['senha'] = 'A senha deve ter pelo menos 8 caracteres.';
        } elseif (strlen($dados['senha']) > 72) {
            $erros['senha'] = 'A senha deve ter até 72 caracteres.';
        }

        if ($dados['senha'] !== $dados['senha_confirmacao']) {
            $erros['senha_confirmacao'] = 'As senhas não conferem.';
        }

        return $erros;
    }
}
