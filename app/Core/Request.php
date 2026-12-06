<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Representa a requisição HTTP atual: método, caminho e dados enviados.
 */
final class Request
{
    private ?array $corpoJson = null;

    /**
     * Formulários HTML só enviam GET e POST. Para usar PUT e DELETE nas telas,
     * o formulário envia um campo oculto _method (method spoofing).
     */
    public function metodo(): string
    {
        $metodo = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

        if ($metodo === 'HEAD') {
            return 'GET';
        }

        // Só vale para as telas: a API recebe PUT e DELETE de verdade.
        if ($metodo === 'POST' && !$this->ehApi() && isset($_POST['_method']) && is_string($_POST['_method'])) {
            $simulado = strtoupper($_POST['_method']);
            if (in_array($simulado, ['PUT', 'PATCH', 'DELETE'], true)) {
                return $simulado;
            }
        }

        return $metodo;
    }

    public function caminho(): string
    {
        $caminho = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $caminho = rtrim(is_string($caminho) ? $caminho : '/', '/');

        return $caminho === '' ? '/' : $caminho;
    }

    /**
     * Dados do corpo: JSON (API) ou formulário (telas).
     */
    public function todos(): array
    {
        if ($this->ehJson()) {
            if ($this->corpoJson === null) {
                $dados = json_decode((string) file_get_contents('php://input'), true);
                $this->corpoJson = is_array($dados) ? $dados : [];
            }
            return $this->corpoJson;
        }

        return $_POST;
    }

    /**
     * Valor de um campo do corpo como texto, sem espaços nas pontas.
     * Valores que não são texto (ex.: arrays) viram string vazia.
     */
    public function texto(string $campo): string
    {
        $valor = $this->todos()[$campo] ?? '';

        if (is_int($valor) || is_float($valor)) {
            return (string) $valor;
        }

        return is_string($valor) ? self::limpar($valor) : '';
    }

    /** Parâmetro da query string (?busca=...). */
    public function query(string $campo): string
    {
        $valor = $_GET[$campo] ?? '';

        return is_string($valor) ? self::limpar($valor) : '';
    }

    /**
     * Remove espaços nas pontas e troca bytes que não são UTF-8 válido,
     * que o PostgreSQL recusaria com erro.
     */
    private static function limpar(string $valor): string
    {
        if (!mb_check_encoding($valor, 'UTF-8')) {
            $valor = mb_convert_encoding($valor, 'UTF-8', 'UTF-8');
        }

        return trim($valor);
    }

    public function ehApi(): bool
    {
        $caminho = $this->caminho();

        return $caminho === '/api' || str_starts_with($caminho, '/api/');
    }

    public function ehJson(): bool
    {
        return str_contains(strtolower($_SERVER['CONTENT_TYPE'] ?? ''), 'application/json');
    }

    /** O Render encerra o HTTPS no proxy e avisa pelo cabeçalho X-Forwarded-Proto. */
    public function ehHttps(): bool
    {
        if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
            return true;
        }

        return strtolower($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    }
}
