<?php

namespace App\Core;

class Auth
{
    private static string $secret = 'your-secret-key-here'; // Should be in config/env

    /**
     * Generate JWT token.
     */
    public static function generateToken(int $userId): string
    {
        $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
        $payload = json_encode([
            'user_id' => $userId,
            'iat' => time(),
            'exp' => time() + (24 * 60 * 60), // 24 hours
        ]);

        $base64Header = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
        $base64Payload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($payload));

        $signature = hash_hmac('sha256', $base64Header.'.'.$base64Payload, self::$secret, true);
        $base64Signature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));

        return $base64Header.'.'.$base64Payload.'.'.$base64Signature;
    }

    /**
     * Verify JWT token and return payload.
     */
    public static function verifyToken(string $token): ?array
    {
        $parts = explode('.', $token);

        if (count($parts) !== 3) {
            return null;
        }

        [$header, $payload, $signature] = $parts;

        // Verify signature
        $validSignature = hash_hmac('sha256', $header.'.'.$payload, self::$secret, true);
        $validBase64Signature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($validSignature));

        if (!hash_equals($signature, $validBase64Signature)) {
            return null;
        }

        // Decode payload
        $decodedPayload = json_decode(base64_decode(str_replace(['-', '_'], ['+', '/'], $payload)), true);

        if (!$decodedPayload) {
            return null;
        }

        // Check expiration
        if (isset($decodedPayload['exp']) && $decodedPayload['exp'] < time()) {
            return null;
        }

        return $decodedPayload;
    }

    /**
     * Extract user ID from Authorization header.
     */
    public static function userIdFromHeader(array $headers): ?int
    {
        // Case-insensitive header lookup
        $headers = array_change_key_case($headers, CASE_LOWER);

        $authorization = $headers['authorization'] ?? null;

        if (!$authorization) {
            return null;
        }

        // Extract token from "Bearer <token>"
        if (preg_match('/Bearer\s+(.*)$/i', $authorization, $matches)) {
            $token = $matches[1];
            $payload = self::verifyToken($token);

            return $payload['user_id'] ?? null;
        }

        return null;
    }

    /**
     * Get current authenticated user ID from request.
     */
    public static function userId(Request $request): ?int
    {
        return $request->userId ?? null;
    }
}
