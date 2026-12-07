<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\HttpException;
use App\Services\AuthService;

/**
 * Login e logout pela API. Depois do login, o cookie de sessão
 * devolvido deve ser enviado nas próximas requisições.
 */
final class AuthApiController extends Controller
{
    /** POST /api/login  {"email": "...", "senha": "..."} */
    public function login(): void
    {
        $auth = new AuthService();
        $usuario = $auth->autenticar(
            $this->request->texto('email'),
            (string) ($this->request->todos()['senha'] ?? '')
        );

        if ($usuario === null) {
            throw new HttpException(401, 'E-mail ou senha inválidos.');
        }

        $auth->iniciarSessao($usuario);
        $this->json(['usuario' => [
            'id' => (int) $usuario['id'],
            'nome' => $usuario['nome'],
            'email' => $usuario['email'],
        ]]);
    }

    /** POST /api/logout */
    public function logout(): void
    {
        (new AuthService())->encerrarSessao();
        $this->json(null, 204);
    }
}
