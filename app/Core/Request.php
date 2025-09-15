<?php

namespace App\Core;

class Request
{
    public string $method;
    public string $path;
    public array $query;
    public array $body;
    public array $headers;
    public ?int $userId = null; // To store authenticated user ID

    public function __construct(string $method, string $path, array $query = [], array $body = [], array $headers = [])
    {
        $this->method = strtoupper($method);
        $this->path = $path;
        $this->query = $query;
        $this->body = $body;
        $this->headers = $headers;
    }

    public static function capture(): self
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $query = $_GET;

        // Get request body
        $body = [];
        $input = file_get_contents('php://input');
        if ($input) {
            $decoded = json_decode($input, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $body = $decoded;
            }
        }

        // For POST requests, also include $_POST data
        if ($method === 'POST' && !empty($_POST)) {
            $body = array_merge($body, $_POST);
        }

        // Get headers
        $headers = function_exists('getallheaders') ? getallheaders() : [];

        return new self($method, $path, $query, $body, $headers);
    }

    public function input(?string $key = null, $default = null)
    {
        if ($key === null) {
            return $this->body;
        }

        return $this->body[$key] ?? $default;
    }

    public function query(?string $key = null, $default = null)
    {
        if ($key === null) {
            return $this->query;
        }

        return $this->query[$key] ?? $default;
    }

    public function header(string $key, $default = null)
    {
        // Case-insensitive header lookup
        $headers = array_change_key_case($this->headers, CASE_LOWER);
        $key = strtolower($key);

        return $headers[$key] ?? $default;
    }

    public function bearerToken(): ?string
    {
        $authorization = $this->header('authorization');

        if ($authorization && preg_match('/Bearer\s+(.*)$/i', $authorization, $matches)) {
            return $matches[1];
        }

        return null;
    }
}
