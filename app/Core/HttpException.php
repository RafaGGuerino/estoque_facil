<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Exceção que já carrega o status HTTP da resposta (404, 405, 409...).
 */
final class HttpException extends \RuntimeException
{
    public function __construct(public readonly int $status, string $mensagem = '')
    {
        parent::__construct($mensagem !== '' ? $mensagem : self::mensagemPadrao($status), $status);
    }

    public static function mensagemPadrao(int $status): string
    {
        return match ($status) {
            400 => 'Requisição inválida.',
            401 => 'Faça login para continuar.',
            403 => 'Acesso negado.',
            404 => 'Página ou registro não encontrado.',
            405 => 'Método HTTP não permitido para esta rota.',
            409 => 'A operação conflita com outros dados.',
            415 => 'Envie os dados em JSON (Content-Type: application/json).',
            419 => 'Sua sessão expirou. Recarregue a página e tente novamente.',
            422 => 'Dados inválidos.',
            default => 'Não foi possível concluir a solicitação.',
        };
    }
}
