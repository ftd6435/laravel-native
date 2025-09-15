<?php

namespace App\Core;

class Validator
{
    protected $data;
    protected $rules;
    protected $errors = [];
    protected $contextId;

    public function __construct(array $data, array $rules, ?int $contextId = null)
    {
        $this->data = $data;
        $this->rules = $rules;
        $this->contextId = $contextId;
    }

    public static function make(array $data, array $rules, ?int $contextId = null): self
    {
        return new self($data, $rules, $contextId);
    }

    public function fails(): bool
    {
        $this->validate();

        return !empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    private function validate(): void
    {
        foreach ($this->rules as $field => $ruleString) {
            $rules = explode('|', $ruleString);
            $value = $this->data[$field] ?? null;

            $isNullable = in_array('nullable', $rules, true);

            foreach ($rules as $rule) {
                [$ruleName, $param] = array_pad(explode(':', $rule, 2), 2, null);

                // Skip validation if field is nullable and empty
                if ($ruleName !== 'required' && $isNullable && ($value === null || $value === '')) {
                    continue;
                }

                switch ($ruleName) {
                    case 'required':
                        if (is_null($value) || $value === '') {
                            $this->addError($field, "$field est obligatoire");
                        }
                        break;

                    case 'string':
                        if (!is_null($value) && !is_string($value)) {
                            $this->addError($field, "$field dois être une chaîne de caractère");
                        }
                        break;

                    case 'numeric':
                        if (!is_null($value) && !is_numeric($value)) {
                            $this->addError($field, "$field dois être un numérique");
                        }
                        break;

                    case 'integer':
                        if (!is_null($value) && filter_var($value, FILTER_VALIDATE_INT) === false) {
                            $this->addError($field, "$field dois être un entier");
                        }
                        break;

                    case 'email':
                        if ($value && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                            $this->addError($field, "$field dois être une adresse email valide");
                        }
                        break;

                    case 'min':
                        if ($value && strlen($value) < (int) $param) {
                            $this->addError($field, "$field dois avoir au moins $param caractères");
                        }
                        break;

                    case 'max':
                        if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
                            // File size check in KB
                            $maxSizeKB = (int) $param;
                            $fileSizeKB = $_FILES[$field]['size'] / 1024;
                            if ($fileSizeKB > $maxSizeKB) {
                                $this->addError($field, "$field ne dois pas dépasser {$maxSizeKB} KB");
                            }
                        } elseif ($value && strlen($value) > (int) $param) {
                            // String length
                            $this->addError($field, "$field ne dois pas dépasser $param caractères");
                        }
                        break;

                    case 'mimes':
                        if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
                            $allowed = explode(',', $param);
                            $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
                            if (!in_array($ext, $allowed)) {
                                $this->addError($field, "$field dois être un fichier de type: ".implode(', ', $allowed));
                            }
                        }
                        break;

                    case 'in':
                        $options = explode(',', $param);
                        if (!in_array($value, $options)) {
                            $this->addError($field, "$field dois être l'une de ces options: ".implode(', ', $options));
                        }
                        break;

                    case 'date':
                        if ($value && !strtotime($value)) {
                            $this->addError($field, "$field dois être une date valide");
                        }
                        break;

                    case 'after_or_equal':
                        if ($value) {
                            $compare = new \DateTime($param);
                            $dateVal = new \DateTime($value);
                            if ($dateVal < $compare) {
                                $this->addError($field, "$field dois être supérieur ou égale à $param");
                            }
                        }
                        break;

                    case 'unique':
                        // format: table,column
                        [$table, $column] = explode(',', $param);
                        $db = (new Database())->pdo();
                        $sql = "SELECT id FROM $table WHERE $column = :val";
                        if ($this->contextId) {
                            $sql .= ' AND id != :id';
                        }
                        $stmt = $db->prepare($sql);
                        $params = ['val' => $value];
                        if ($this->contextId) {
                            $params['id'] = $this->contextId;
                        }
                        $stmt->execute($params);
                        if ($stmt->fetch()) {
                            $this->addError($field, "$field existe déjà");
                        }
                        break;

                    case 'exists':
                        // format: table,column
                        [$table, $column] = explode(',', $param);
                        $db = (new Database())->pdo();
                        $sql = "SELECT id FROM $table WHERE $column = :val LIMIT 1";
                        $stmt = $db->prepare($sql);
                        $stmt->execute(['val' => $value]);
                        if (!$stmt->fetch()) {
                            $this->addError($field, "$field n'existe pas dans $table");
                        }
                        break;
                }
            }
        }
    }

    private function addError(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
    }
}
