<?php

declare(strict_types=1);

/*
 * Inicialização da aplicação: define a pasta raiz, registra o autoloader
 * das classes (namespace App\ -> pasta app/) e carrega as variáveis do .env.
 */

use App\Core\Env;

define('BASE_PATH', dirname(__DIR__));

spl_autoload_register(function (string $classe): void {
    $prefixo = 'App\\';
    if (!str_starts_with($classe, $prefixo)) {
        return;
    }

    $relativo = str_replace('\\', '/', substr($classe, strlen($prefixo)));
    $arquivo = BASE_PATH . '/app/' . $relativo . '.php';

    if (is_file($arquivo)) {
        require $arquivo;
    }
});

require BASE_PATH . '/app/helpers.php';

Env::carregar(BASE_PATH . '/.env');
date_default_timezone_set('America/Sao_Paulo');
