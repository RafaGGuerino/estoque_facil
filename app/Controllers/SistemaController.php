<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

final class SistemaController extends Controller
{
    /** GET /health — usado pelo Render para saber se o serviço está no ar. */
    public function health(): void
    {
        try {
            Database::conexao()->query('SELECT 1');
            $this->json(['status' => 'ok', 'banco' => 'ok']);
        } catch (\Throwable $erro) {
            error_log('Health check: ' . $erro->getMessage());
            $this->json(['status' => 'erro', 'banco' => 'indisponivel'], 503);
        }
    }
}
