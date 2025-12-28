<?php

class AuthController
{
    public function register(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (
            empty($data['name']) ||
            empty($data['email']) ||
            empty($data['password'])
        ) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing fields']);
            return;
        }

        AuthService::register(
            $data['name'],
            $data['email'],
            $data['password']
        );

        http_response_code(201);
        echo json_encode(['message' => 'User registered']);
    }

    public function login(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (empty($data['email']) || empty($data['password'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing credentials']);
            return;
        }

        $token = AuthService::login(
            $data['email'],
            $data['password']
        );

        if (!$token) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid credentials']);
            return;
        }

        echo json_encode(['token' => $token]);
    }

    public function logout(): void
    {
        $headers = getallheaders();

        if (!isset($headers['Authorization'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Token required']);
            return;
        }

        if (!preg_match('/Bearer\s(\S+)/', $headers['Authorization'], $matches)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid token']);
            return;
        }

        AuthService::logout($matches[1]);

        echo json_encode(['message' => 'Logged out']);
    }
}
