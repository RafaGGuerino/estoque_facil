<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Services\AuthService;
use App\Validations\ValidacaoException;

/**
 * Telas de login, cadastro e logout.
 */
final class AuthController extends Controller
{
    private AuthService $auth;

    public function __construct(Request $request)
    {
        parent::__construct($request);
        $this->auth = new AuthService();
    }

    /** GET /login */
    public function formLogin(): void
    {
        $this->view('auth/login', ['titulo' => 'Entrar', 'email' => ''], 200, 'layouts/simples');
    }

    /** POST /login */
    public function login(): void
    {
        $email = $this->request->texto('email');
        $usuario = $this->auth->autenticar($email, (string) ($this->request->todos()['senha'] ?? ''));

        if ($usuario === null) {
            $this->view('auth/login', [
                'titulo' => 'Entrar',
                'email' => $email,
                'erroLogin' => 'E-mail ou senha inválidos.',
            ], 401, 'layouts/simples');
            return;
        }

        $this->auth->iniciarSessao($usuario);
        $this->redirecionar('/');
    }

    /** GET /cadastro */
    public function formCadastro(): void
    {
        $this->view('auth/cadastro', ['titulo' => 'Criar conta', 'dados' => [], 'erros' => []], 200, 'layouts/simples');
    }

    /** POST /cadastro */
    public function cadastrar(): void
    {
        $dados = [
            'nome' => $this->request->texto('nome'),
            'email' => $this->request->texto('email'),
            'senha' => (string) ($this->request->todos()['senha'] ?? ''),
            'senha_confirmacao' => (string) ($this->request->todos()['senha_confirmacao'] ?? ''),
        ];

        try {
            $usuario = $this->auth->registrar($dados);
        } catch (ValidacaoException $erro) {
            $this->view('auth/cadastro', [
                'titulo' => 'Criar conta',
                'dados' => $dados,
                'erros' => $erro->erros,
            ], 422, 'layouts/simples');
            return;
        }

        $this->auth->iniciarSessao($usuario);
        Session::flash('sucesso', 'Conta criada com sucesso. Bem-vindo(a)!');
        $this->redirecionar('/');
    }

    /** POST /logout */
    public function logout(): void
    {
        $this->auth->encerrarSessao();
        $this->redirecionar('/login');
    }
}
