<?php
declare(strict_types=1);

class AuthMiddleware
{
    public static function requireAuth(): void
    {
        if (!is_logged_in()) {
            flash('error', 'Please sign in to continue.');
            redirect('/login');
        }
    }

    public static function requireRole(string ...$roles): void
    {
        self::requireAuth();
        if (!has_role(...$roles)) {
            http_response_code(403);
            view('frontend/403', ['pageTitle' => '403 Forbidden'], 'layouts/main');
            exit;
        }
    }

    public static function requireGuest(): void
    {
        if (is_logged_in()) {
            $role = $_SESSION['user']['role'] ?? 'customer';
            $dest = match ($role) {
                'admin'  => '/admin/dashboard',
                'seller' => '/seller/dashboard',
                default  => '/customer/dashboard',
            };
            redirect($dest);
        }
    }

    public static function checkLoginRateLimit(string $email): bool
    {
        $key = 'login_attempts_' . md5(strtolower($email) . ($_SERVER['REMOTE_ADDR'] ?? ''));
        $data = $_SESSION[$key] ?? ['count' => 0, 'reset_at' => time() + 900];
        if (time() > $data['reset_at']) {
            $data = ['count' => 0, 'reset_at' => time() + 900];
        }
        $_SESSION[$key] = $data;
        return $data['count'] < 5;
    }

    public static function recordFailedLogin(string $email): void
    {
        $key = 'login_attempts_' . md5(strtolower($email) . ($_SERVER['REMOTE_ADDR'] ?? ''));
        $data = $_SESSION[$key] ?? ['count' => 0, 'reset_at' => time() + 900];
        $data['count']++;
        $_SESSION[$key] = $data;
    }

    public static function clearLoginAttempts(string $email): void
    {
        $key = 'login_attempts_' . md5(strtolower($email) . ($_SERVER['REMOTE_ADDR'] ?? ''));
        unset($_SESSION[$key]);
    }
}
