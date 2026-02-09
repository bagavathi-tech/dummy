<?php

class AuthMiddleware {
    
    public function handle() {
        // Get Authorization header
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? null;

        if (!$authHeader) {
            Response::unauthorized('Authorization header missing');
        }

        // Check Bearer format
        if (!preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            Response::unauthorized('Invalid authorization format. Use: Bearer <token>');
        }

        $token = $matches[1];

        // Validate JWT
        $payload = JWT::decode($token);

        if (!$payload) {
            Response::unauthorized('Invalid or expired token');
        }

        // Attach user data to global variable
        $GLOBALS['auth_user'] = $payload;
    }

    public static function user() {
        return $GLOBALS['auth_user'] ?? null;
    }

    public static function userId() {
        $user = self::user();
        return $user['user_id'] ?? null;
    }
}
