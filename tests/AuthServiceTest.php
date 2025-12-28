<?php

use PHPUnit\Framework\TestCase;

// Si no usas PSR-4, asegúrate de incluir manualmente las clases
require_once __DIR__ . '/../src/Services/AuthService.php';
require_once __DIR__ . '/../src/Models/User.php';
require_once __DIR__ . '/../src/Database.php';

class AuthServiceTest extends TestCase
{
    private static string $email;
    private static string $password = '123456';

    public static function setUpBeforeClass(): void
    {
        // Generar email único para evitar conflictos en DB
        self::$email = 'unit' . time() . '@test.com';

        // Registrar usuario para pruebas
        AuthService::register('Unit Test User', self::$email, self::$password);
    }

    public function test_login_returns_token_with_correct_credentials(): void
    {
        $token = AuthService::login(self::$email, self::$password);

        $this->assertIsString($token);
        $this->assertNotEmpty($token);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $token = AuthService::login(self::$email, 'wrong_password');

        $this->assertNull($token);
    }

    public function test_logout_clears_token(): void
    {
        $token = AuthService::login(self::$email, self::$password);
        $this->assertNotNull($token);

        // Logout
        AuthService::logout($token);

        // Intentar usar token para obtener usuario
        $user = AuthService::userFromToken($token); // Creamos método helper
        $this->assertNull($user);
    }
}
