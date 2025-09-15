<?php

namespace App\Core;

use App\Models\AccessToken;

class AuthMiddleware
{
    /**
     * Run authentication check.
     */
    public static function handle(Request $req, Response $res)
    {
        // Get headers
        $headers = function_exists('getallheaders') ? getallheaders() : [];

        // Normalize case
        if (!isset($headers['Authorization'])) {
            $headers = array_change_key_case($headers, CASE_LOWER);
            if (isset($headers['authorization'])) {
                $headers['Authorization'] = $headers['authorization'];
            }
        }

        // Check header existence
        if (!isset($headers['Authorization'])) {
            return $res->json([
                'error' => 'Token manquant dans l’en-tête Authorization.',
            ], 401);
        }

        // Extract Bearer token
        $authHeader = trim($headers['Authorization']);
        if (stripos($authHeader, 'Bearer ') !== 0) {
            return $res->json([
                'error' => 'Format de token invalide. Utilisez "Bearer <token>".',
            ], 401);
        }

        $token = substr($authHeader, 7);

        // Lookup token in DB
        $tokenModel = new AccessToken();
        $tokenRow = $tokenModel->findValidToken($token);

        if (!$tokenRow) {
            return $res->json([
                'error' => 'Token invalide ou expiré.',
            ], 401);
        }

        // Attach user ID to request
        $req->userId = $tokenRow['user_id'];

        return $tokenRow['user_id'];
    }

    /**
     * Returns a callable middleware for router.
     */
    public static function protect(): callable
    {
        return function (Request $req, Response $res) {
            self::handle($req, $res);
        };
    }
}
