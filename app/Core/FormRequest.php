<?php

namespace App\Core;

abstract class FormRequest
{
    protected $data;
    protected $errors = [];
    protected $contextId; // useful for update

    public function __construct(?int $contextId = null)
    {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

        if (stripos($contentType, 'application/json') !== false) {
            // Handle JSON requests
            $this->data = json_decode(file_get_contents('php://input'), true) ?? [];
        } elseif (
            stripos($contentType, 'multipart/form-data') !== false ||
            stripos($contentType, 'application/x-www-form-urlencoded') !== false
        ) {
            // Handle form-data requests
            $this->data = $_POST;

            // Merge uploaded files
            if (!empty($_FILES)) {
                foreach ($_FILES as $key => $file) {
                    $this->data[$key] = $file;
                }
            }
        } else {
            // Fallback: try JSON first, then $_POST
            $this->data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        }

        $this->contextId = $contextId;
    }

    abstract public function rules(): array;

    public function validate(): bool
    {
        $validator = Validator::make($this->data, $this->rules(), $this->contextId);

        if ($validator->fails()) {
            $this->errors = $validator->errors();

            return false;
        }

        return true;
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function input(string $key, $default = null)
    {
        return $this->data[$key] ?? $default;
    }

    public function all(): array
    {
        return $this->data;
    }
}
