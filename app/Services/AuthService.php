<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Session;
use App\Models\Usuario;
use App\Validations\UsuarioValidacao;
use App\Validations\ValidacaoException;

/**
 * Regras de cadastro, login e logout.
 */
final class AuthService
{
    /** Hash de uma senha aleatória descartada, usado quando o e-mail não existe. */
    private const HASH_FICTICIO = '$2y$10$T29SmnvoHtAEKQeF/msPkO0uvvHKxuYMDrqSkfMtdB5PciCQbSGOC';

    /**
     * Cria a conta e devolve o usuário criado.
     *
     * @throws ValidacaoException
     */
    public function registrar(array $dados): array
    {
        $dados['email'] = mb_strtolower($dados['email']);

        $erros = UsuarioValidacao::validarCadastro($dados);
        if (!isset($erros['email']) && Usuario::emailExiste($dados['email'])) {
            $erros['email'] = 'Já existe uma conta com este e-mail.';
        }
        if ($erros !== []) {
            throw new ValidacaoException($erros);
        }

        // password_hash usa bcrypt com salt aleatório; a senha em texto nunca é salva.
        $hash = password_hash($dados['senha'], PASSWORD_DEFAULT);
        $id = Usuario::criar($dados['nome'], $dados['email'], $hash);

        return ['id' => $id, 'nome' => $dados['nome'], 'email' => $dados['email']];
    }

    /**
     * Confere e-mail e senha. Devolve o usuário ou null.
     */
    public function autenticar(string $email, string $senha): ?array
    {
        $usuario = Usuario::buscarPorEmail(mb_strtolower(trim($email)));

        // Mesmo sem usuário, roda password_verify para o tempo de resposta
        // não revelar quais e-mails estão cadastrados.
        $hash = $usuario['senha_hash'] ?? self::HASH_FICTICIO;

        if (!password_verify($senha, $hash) || $usuario === null) {
            return null;
        }

        unset($usuario['senha_hash']);

        return $usuario;
    }

    public function iniciarSessao(array $usuario): void
    {
        // Novo ID de sessão após o login evita ataques de fixação de sessão.
        Session::regenerar();
        Session::set('usuario_id', (int) $usuario['id']);
        Session::set('usuario_nome', $usuario['nome']);
    }

    public function encerrarSessao(): void
    {
        Session::destruir();
    }

    public static function usuarioId(): ?int
    {
        $id = Session::get('usuario_id');

        return is_int($id) ? $id : null;
    }

    public static function usuarioNome(): string
    {
        return (string) Session::get('usuario_nome', '');
    }
}
