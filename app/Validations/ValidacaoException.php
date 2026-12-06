<?php

declare(strict_types=1);

namespace App\Validations;

/**
 * Lançada pelos services quando os dados não passam na validação.
 * $erros tem o formato ['campo' => 'mensagem'].
 */
final class ValidacaoException extends \RuntimeException
{
    /** @param array<string, string> $erros */
    public function __construct(public readonly array $erros)
    {
        parent::__construct(implode(' ', $erros));
    }
}
