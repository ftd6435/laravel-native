<?php

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Models\AccessToken;
use App\Models\User;
use App\Requests\UserLoginRequest;
use App\Requests\UserSignupRequest;
use App\Traits\ApiResponse;

class AuthController
{
    use ApiResponse;

    /**
     * User Registration.
     */
    public function signup()
    {
        $request = new UserSignupRequest();

        if (!$request->validate()) {
            return $this->errorResponse('Erreur de validation des données', $request->errors(), 422);
        }

        $userModel = new User();
        $data = $request->all();
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);

        $user = $userModel->create($data);

        return Response::json([
            'status' => 1,
            'message' => 'Utilisateur créé avec succès.',
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'username' => $user['username'] ?? null,
                'email' => $user['email'],
            ],
        ], 201);
    }

    /**
     * User Login.
     */
    public function login()
    {
        $request = new UserLoginRequest();

        if (!$request->validate()) {
            return $this->errorResponse('Erreur de validation des données', $request->errors(), 422);
        }

        $userModel = new User();

        $data = $request->all();
        $user = $userModel->findByEmail($data['email']);

        if (!$user || !password_verify($data['password'], $user['password'])) {
            return $this->errorResponse('Votre email ou mot de passe est incorrect.');
        }

        // Generate a new token
        $token = bin2hex(random_bytes(40));
        $expiresAt = date('Y-m-d H:i:s', strtotime('+1 day'));

        // Store token in DB
        $tokenModel = new AccessToken();
        $tokenModel->create([
            'user_id' => $user['id'],
            'token' => $token,
            'expires_at' => $expiresAt,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);

        return Response::json([
            'message' => 'Authentifié avec succès',
            'token' => $token,
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'username' => $user['username'] ?? null,
                'email' => $user['email'],
            ],
        ]);
    }

    /**
     * User Logout.
     */
    public function logout(Request $req)
    {
        $headers = function_exists('getallheaders') ? getallheaders() : [];
        $headers = array_change_key_case($headers, CASE_LOWER);

        $authHeader = $headers['authorization'] ?? null;
        if ($authHeader && stripos($authHeader, 'Bearer ') === 0) {
            $token = substr($authHeader, 7);

            $tokenModel = new AccessToken();
            $tokenModel->deleteByToken($token);
        }

        return Response::json([
            'status' => 1,
            'message' => 'Utilisateur déconnecté avec succès.',
        ]);
    }
}
