<?php

use PHPUnit\Framework\TestCase;

class ApiTest extends TestCase
{
    private string $baseUrl = 'http://localhost:8000';
    private static string $token;
    private static string $email;

    public static function setUpBeforeClass(): void
    {
        self::$email = 'test' . time() . '@test.com';

        // Register
        self::requestStatic('POST', '/register', [
            'name' => 'Test User',
            'email' => self::$email,
            'password' => '123456'
        ]);

        // Login
        [$status, $data] = self::requestStatic('POST', '/login', [
            'email' => self::$email,
            'password' => '123456'
        ]);

        if ($status === 200 && isset($data['token'])) {
            self::$token = $data['token'];
        }
    }

    private static function requestStatic(
        string $method,
        string $endpoint,
        array $data = [],
        ?string $token = null
    ): array {
        $ch = curl_init('http://localhost:8000' . $endpoint);

        $headers = ['Content-Type: application/json'];

        if ($token) {
            $headers[] = 'Authorization: Bearer ' . $token;
        }

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_POSTFIELDS     => $data ? json_encode($data) : null
        ]);

        $response = curl_exec($ch);
        $status   = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        return [$status, json_decode($response, true)];
    }

    public function test_user_can_login()
    {
        $this->assertNotEmpty(self::$token);
    }

    public function test_create_task_with_token()
    {
        [$status, $data] = self::requestStatic(
            'POST',
            '/tasks',
            [
                'title' => 'Task from test',
                'description' => 'Created via PHPUnit',
                'status' => 'pending',
                'due_date' => '2025-12-31'
            ],
            self::$token
        );

        $this->assertEquals(201, $status);
        $this->assertEquals('Task from test', $data['title']);
    }
}
