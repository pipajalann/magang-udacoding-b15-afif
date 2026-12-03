<?php
declare(strict_types=1);

/**
 * Class Auth untuk login/logout admin, proteksi halaman, dan token CSRF.
 */
class Auth
{
    public static function mulaiSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function sudahLogin(): bool
    {
        self::mulaiSession();
        return isset($_SESSION['admin_id']);
    }

    public static function wajibLogin(): void
    {
        if (!self::sudahLogin()) {
            header('Location: login.php');
            exit;
        }
    }

    public static function login(PDO $pdo, string $username, string $password): bool
    {
        self::mulaiSession();

        // Prepared statement mencegah SQL Injection
        $stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE username = :username LIMIT 1');
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id']       = (int) $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            return true;
        }

        return false;
    }

    public static function logout(): void
    {
        self::mulaiSession();
        $_SESSION = [];
        session_destroy();
    }

    public static function username(): string
    {
        self::mulaiSession();
        return (string) ($_SESSION['admin_username'] ?? '');
    }

    /**
     * Menghasilkan / mengambil token CSRF di session.
     */
    public static function csrfToken(): string
    {
        self::mulaiSession();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Memverifikasi token CSRF yang dikirim lewat form POST.
     */
    public static function cekCsrf(?string $token): bool
    {
        self::mulaiSession();
        return is_string($token)
            && isset($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }
}
