<?php

namespace App\Models;

use App\Core\BaseModel;

class AccessToken extends BaseModel
{
    protected $table = 'access_tokens';
    protected $fillable = ['user_id', 'token', 'expires_at', 'user_agent', 'ip_address'];

    public function findValidToken(string $token)
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE token = ? AND expires_at > NOW() LIMIT 1");
        $stmt->execute([$token]);

        return $stmt->fetch();
    }

    public function deleteByToken(string $token)
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE token = ?");

        return $stmt->execute([$token]);
    }
}
