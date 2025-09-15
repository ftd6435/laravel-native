<?php

// app/Core/BaseModel.php

namespace App\Core;

abstract class BaseModel
{
    protected $db;
    protected $table;
    protected $fillable = [];

    public function __construct()
    {
        $this->db = (new Database())->pdo();
    }

    public function create(array $data)
    {
        $fields = array_intersect_key($data, array_flip($this->fillable));
        $columns = implode(',', array_keys($fields));
        $placeholders = ':'.implode(', :', array_keys($fields));

        $stmt = $this->db->prepare("INSERT INTO {$this->table} ($columns) VALUES ($placeholders)");
        $stmt->execute($fields);

        $id = (int) $this->db->lastInsertId();

        return $this->find($id);
    }

    public function update(int $id, array $data)
    {
        $fields = array_intersect_key($data, array_flip($this->fillable));
        $set = implode(', ', array_map(fn ($k) => "$k=:$k", array_keys($fields)));

        $stmt = $this->db->prepare("UPDATE {$this->table} SET $set WHERE id = :id");
        $fields['id'] = $id;

        $stmt->execute($fields);

        return $this->find($id);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        $executed = $stmt->execute(['id' => $id]);

        // Return true only if the query executed successfully AND at least one row was affected
        return $executed && $stmt->rowCount() > 0;
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    public function all(): array
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table}");

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
