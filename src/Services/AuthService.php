<?php

class AuthService
{
    public static function register(string $name, string $email, string $password): bool
    {
        $db = Database::connection();

        $stmt = $db->prepare(
            "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
        );

        return $stmt->execute([
            $name,
            $email,
            password_hash($password, PASSWORD_BCRYPT)
        ]);
    }

    public static function login(string $email, string $password): ?string
    {
        $db = Database::connection();

        $stmt = $db->prepare(
            "SELECT * FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->execute([$email]);

        $data = $stmt->fetch();

        if (!$data || !password_verify($password, $data['password'])) {
            return null;
        }

        $token = bin2hex(random_bytes(32));

        $update = $db->prepare(
            "UPDATE users SET token = ? WHERE id = ?"
        );
        $update->execute([$token, $data['id']]);

        return $token;
    }

    public static function logout(string $token): void
    {
        $db = Database::connection();

        $stmt = $db->prepare(
            "UPDATE users SET token = NULL WHERE token = ?"
        );
        $stmt->execute([$token]);
    }

  public static function user(): User
  {
       $headers = getallheaders();

        $authHeader =
            $headers['Authorization']
            ?? $_SERVER['HTTP_AUTHORIZATION']
            ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
            ?? null;

        if (!$authHeader) {
            throw new Exception('Unauthorized', 401);
        }

        if (!preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            throw new Exception('Unauthorized', 401);
        }

        $token = $matches[1];

        $db = Database::connection();
        $stmt = $db->prepare(
            "SELECT * FROM users WHERE token = ? LIMIT 1"
        );
        $stmt->execute([$token]);

        $data = $stmt->fetch();

        if (!$data) {
            throw new Exception('Unauthorized', 401);
        }

        return new User($data);
   }

   public static function userFromToken(string $token): ?User
  {
    $db = Database::connection();
    $stmt = $db->prepare("SELECT * FROM users WHERE token = ? LIMIT 1");
    $stmt->execute([$token]);

    $data = $stmt->fetch();

    return $data ? new User($data) : null;
  }


}
