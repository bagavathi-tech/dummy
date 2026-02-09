<?php

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function register() {
        $data = JsonMiddleware::getBody();

        // Validate required fields
        $errors = [];
        
        if (empty($data['name'])) {
            $errors['name'] = 'Name is required';
        }
        
        if (empty($data['email'])) {
            $errors['email'] = 'Email is required';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format';
        }
        
        if (empty($data['password'])) {
            $errors['password'] = 'Password is required';
        } elseif (strlen($data['password']) < 6) {
            $errors['password'] = 'Password must be at least 6 characters';
        }

        if (!empty($errors)) {
            Response::validationError($errors);
        }

        // Check if email already exists
        if ($this->userModel->emailExists($data['email'])) {
            Response::error('Email already exists', 409);
        }

        // Hash password
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

        // Create user
        $userData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $hashedPassword
        ];

        if ($this->userModel->create($userData)) {
            Response::success('User registered successfully', [
                'name' => $data['name'],
                'email' => $data['email']
            ], 201);
        } else {
            Response::error('Failed to register user', 500);
        }
    }

    public function login() {
        $data = JsonMiddleware::getBody();

        // Validate required fields
        $errors = [];
        
        if (empty($data['email'])) {
            $errors['email'] = 'Email is required';
        }
        
        if (empty($data['password'])) {
            $errors['password'] = 'Password is required';
        }

        if (!empty($errors)) {
            Response::validationError($errors);
        }

        // Find user by email
        $user = $this->userModel->findByEmail($data['email']);

        if (!$user) {
            Response::error('Invalid credentials', 401);
        }

        // Verify password
        if (!password_verify($data['password'], $user['password'])) {
            Response::error('Invalid credentials', 401);
        }

        // Generate JWT token
        $payload = [
            'user_id' => $user['id'],
            'email' => $user['email'],
            'name' => $user['name']
        ];

        $token = JWT::encode($payload);

        Response::success('Login successful', [
            'token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => env('JWT_EXPIRY', 3600),
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email']
            ]
        ]);
    }

    public function me() {
        $user = AuthMiddleware::user();
        
        Response::success('User details retrieved', [
            'user' => $user
        ]);
    }
}
