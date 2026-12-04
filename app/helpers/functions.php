<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    $path = '/' . ltrim($path, '/');
    return APP_URL . ($path === '/' ? '' : $path);
}

function asset(string $path): string
{
    return APP_URL . '/assets/' . ltrim($path, '/');
}

function redirect(string $path): never
{
    $target = str_starts_with($path, 'http') ? $path : url($path);
    header("Location: {$target}");
    exit;
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }
    $val = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $val;
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool
{
    $token = $_POST['_csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    return is_string($token) && hash_equals(csrf_token(), $token);
}

function require_csrf(): void
{
    if (!verify_csrf()) {
        http_response_code(403);
        if (is_ajax()) {
            json_response(['success' => false, 'message' => 'Invalid CSRF token.'], 403);
        }
        die('403 Forbidden: Invalid CSRF token.');
    }
}

function is_ajax(): bool
{
    return (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
        || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
}

function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function format_price(float|int|string $amount): string
{
    return '₹' . number_format((float)$amount, 2);
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    return trim($text, '-') ?: 'item-' . time();
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return !empty($_SESSION['user']['id']);
}

function has_role(string ...$roles): bool
{
    return is_logged_in() && in_array($_SESSION['user']['role'] ?? '', $roles, true);
}

function view(string $template, array $data = [], ?string $layout = 'layouts/main'): void
{
    extract($data, EXTR_SKIP);
    $viewFile = VIEW_PATH . '/' . ltrim($template, '/') . '.php';
    if (!file_exists($viewFile)) {
        http_response_code(500);
        die("View not found: " . e($template));
    }

    ob_start();
    require $viewFile;
    $content = ob_get_clean();

    if ($layout !== null) {
        $layoutFile = VIEW_PATH . '/' . ltrim($layout, '/') . '.php';
        if (file_exists($layoutFile)) {
            require $layoutFile;
            return;
        }
    }
    echo $content;
}

function upload_file(array $file, string $subdir = 'products', array $allowedMimes = ['image/jpeg', 'image/png', 'image/webp']): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return null;
    }
    if (($file['size'] ?? 0) > UPLOAD_MAX_SIZE) {
        return null;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!in_array($mime, $allowedMimes, true)) {
        return null;
    }

    $extMap = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'application/pdf' => 'pdf',
    ];
    $ext = $extMap[$mime] ?? 'bin';
    $filename = bin2hex(random_bytes(16)) . '.' . $ext;
    $targetDir = UPLOAD_PATH . '/' . trim($subdir, '/');
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $dest = $targetDir . '/' . $filename;
    if (move_uploaded_file($file['tmp_name'], $dest)) {
        return '/uploads/' . trim($subdir, '/') . '/' . $filename;
    }
    return null;
}

function log_activity(?int $userId, string $action, ?string $entityType = null, ?int $entityId = null, ?string $details = null): void
{
    try {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('INSERT INTO activity_logs (user_id, action, entity_type, entity_id, details, ip_address) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$userId, $action, $entityType, $entityId, $details, $_SERVER['REMOTE_ADDR'] ?? null]);
    } catch (Throwable) {
        // Fail silently for audit logging
    }
}
