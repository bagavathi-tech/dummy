<?php

class JsonMiddleware {
    
    public function handle() {
        // Set JSON response header
        header('Content-Type: application/json');

        $method = $_SERVER['REQUEST_METHOD'];

        // For POST, PUT, PATCH requests, validate JSON
        if (in_array($method, ['POST', 'PUT', 'PATCH'])) {
            
            // Check Content-Type header
            $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
            if (strpos($contentType, 'application/json') === false) {
                Response::error('Content-Type must be application/json', 400);
            }

            // Read raw input
            $rawInput = file_get_contents('php://input');

            // Check if body is empty
            if (empty($rawInput)) {
                Response::error('Request body cannot be empty', 400);
            }

            // Decode JSON
            $data = json_decode($rawInput, true);

            // Check for JSON errors
            if (json_last_error() !== JSON_ERROR_NONE) {
                Response::error('Invalid JSON: ' . json_last_error_msg(), 400);
            }

            // Attach decoded data to global variable
            $_REQUEST['body'] = $data;
            $GLOBALS['request_body'] = $data;
        }
    }

    public static function getBody() {
        return $GLOBALS['request_body'] ?? [];
    }
}
