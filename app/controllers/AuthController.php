<?php
declare(strict_types=1);

class AuthController
{
    public function showLogin(): void
    {
        AuthMiddleware::requireGuest();
        view('auth/login', ['pageTitle' => 'Sign In — SimOra'], 'layouts/auth');
    }

    public function showAdminLogin(): void
    {
        AuthMiddleware::requireGuest();
        view('auth/admin-login', ['pageTitle' => 'Admin Portal — SimOra'], 'layouts/auth');
    }

    public function login(): void
    {
        require_csrf();
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            flash('error', 'Please enter a valid email and password.');
            redirect('/login');
        }

        if (!AuthMiddleware::checkLoginRateLimit($email)) {
            flash('error', 'Too many failed login attempts. Please try again in 15 minutes.');
            redirect('/login');
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            AuthMiddleware::recordFailedLogin($email);
            flash('error', 'Invalid email or password.');
            redirect('/login');
        }

        if ($user['status'] === 'suspended') {
            flash('error', 'Your account has been suspended. Please contact support.');
            redirect('/login');
        }

        if ($user['status'] === 'rejected') {
            flash('error', 'Your account application was not approved.');
            redirect('/login');
        }

        AuthMiddleware::clearLoginAttempts($email);
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id'     => (int)$user['id'],
            'name'   => $user['name'],
            'email'  => $user['email'],
            'role'   => $user['role'],
            'status' => $user['status'],
            'avatar' => $user['avatar'],
        ];

        $pdo->prepare('UPDATE users SET last_login_at = NOW() WHERE id = ?')->execute([$user['id']]);
        log_activity((int)$user['id'], 'user_login', 'user', (int)$user['id']);

        flash('success', 'Welcome back, ' . $user['name'] . '!');
        $dest = match ($user['role']) {
            'admin'  => '/admin/dashboard',
            'seller' => '/seller/dashboard',
            default  => '/customer/dashboard',
        };
        redirect($dest);
    }

    public function showRegister(): void
    {
        AuthMiddleware::requireGuest();
        view('auth/register', ['pageTitle' => 'Create Account — SimOra'], 'layouts/auth');
    }

    public function register(): void
    {
        require_csrf();
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirmation'] ?? '';

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
            flash('error', 'Please fill in all fields. Password must be at least 8 characters.');
            redirect('/register');
        }

        if ($password !== $confirm) {
            flash('error', 'Passwords do not match.');
            redirect('/register');
        }

        $pdo = Database::getConnection();
        $exists = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $exists->execute([$email]);
        if ($exists->fetch()) {
            flash('error', 'An account with this email already exists.');
            redirect('/register');
        }

        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password, phone, role, status, email_verified_at) VALUES (?, ?, ?, ?, "customer", "active", NOW())');
        $stmt->execute([$name, $email, $hash, $phone ?: null]);
        $userId = (int)$pdo->lastInsertId();

        // Create wishlist for customer
        $pdo->prepare('INSERT INTO wishlists (user_id) VALUES (?)')->execute([$userId]);
        log_activity($userId, 'customer_register', 'user', $userId);

        flash('success', 'Account created! Please sign in.');
        redirect('/login');
    }

    public function showSellerRegister(): void
    {
        AuthMiddleware::requireGuest();
        view('auth/seller-register', ['pageTitle' => 'Become a Seller — SimOra'], 'layouts/auth');
    }

    public function registerSeller(): void
    {
        require_csrf();
        $name = trim($_POST['owner_name'] ?? '');
        $storeName = trim($_POST['store_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['business_address'] ?? '');
        $description = trim($_POST['store_description'] ?? '');
        $bankName = trim($_POST['bank_name'] ?? '');
        $bankAccount = trim($_POST['bank_account_number'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($name === '' || $storeName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
            flash('error', 'Please complete all required fields (password min 8 chars).');
            redirect('/seller/register');
        }

        $pdo = Database::getConnection();
        $exists = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $exists->execute([$email]);
        if ($exists->fetch()) {
            flash('error', 'An account with this email already exists.');
            redirect('/seller/register');
        }

        $logoPath = !empty($_FILES['store_logo']['name']) ? upload_file($_FILES['store_logo'], 'stores') : null;
        $docPath = !empty($_FILES['business_document']['name']) ? upload_file($_FILES['business_document'], 'stores', ['image/jpeg', 'image/png', 'application/pdf']) : null;

        try {
            $pdo->beginTransaction();
            $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password, phone, role, status) VALUES (?, ?, ?, ?, "seller", "pending")');
            $stmt->execute([$name, $email, $hash, $phone]);
            $userId = (int)$pdo->lastInsertId();

            $slug = slugify($storeName) . '-' . rand(100, 999);
            $stmtProfile = $pdo->prepare(
                'INSERT INTO seller_profiles (user_id, store_name, store_slug, owner_name, business_email, business_phone, business_address, store_description, store_logo, business_document, bank_name, bank_account_number, approval_status, is_visible)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "pending", 0)'
            );
            $stmtProfile->execute([$userId, $storeName, $slug, $name, $email, $phone, $address, $description, $logoPath, $docPath, $bankName, $bankAccount]);
            $pdo->commit();

            log_activity($userId, 'seller_register', 'seller', $userId, "Store: {$storeName}");
            flash('success', 'Seller application submitted! Your store is pending Super Admin approval.');
            redirect('/login');
        } catch (Throwable $e) {
            $pdo->rollBack();
            error_log('Seller Register Error: ' . $e->getMessage());
            flash('error', 'Unable to submit application. Please try again.');
            redirect('/seller/register');
        }
    }

    public function logout(): void
    {
        if (is_logged_in()) {
            log_activity((int)$_SESSION['user']['id'], 'user_logout');
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        redirect('/login');
    }

    public function showForgotPassword(): void
    {
        view('auth/forgot-password', ['pageTitle' => 'Forgot Password — SimOra'], 'layouts/auth');
    }

    public function sendResetLink(): void
    {
        require_csrf();
        $email = trim($_POST['email'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Please enter a valid email address.');
            redirect('/forgot-password');
        }
        $pdo = Database::getConnection();
        $token = bin2hex(random_bytes(32));
        $pdo->prepare('INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))')->execute([$email, $token]);
        flash('success', 'If an account exists for that email, a reset link has been generated. (Dev token: ' . $token . ')');
        redirect('/forgot-password');
    }

    public function showResetPassword(): void
    {
        $token = $_GET['token'] ?? '';
        view('auth/reset-password', ['pageTitle' => 'Reset Password — SimOra', 'token' => $token], 'layouts/auth');
    }

    public function resetPassword(): void
    {
        require_csrf();
        $token = trim($_POST['token'] ?? '');
        $password = $_POST['password'] ?? '';
        if ($token === '' || strlen($password) < 8) {
            flash('error', 'Invalid token or password too short.');
            redirect('/reset-password?token=' . urlencode($token));
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM password_resets WHERE token = ? AND expires_at > NOW() ORDER BY id DESC LIMIT 1');
        $stmt->execute([$token]);
        $reset = $stmt->fetch();
        if (!$reset) {
            flash('error', 'Reset token is invalid or expired.');
            redirect('/forgot-password');
        }

        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        $pdo->prepare('UPDATE users SET password = ? WHERE email = ?')->execute([$hash, $reset['email']]);
        $pdo->prepare('DELETE FROM password_resets WHERE email = ?')->execute([$reset['email']]);

        flash('success', 'Password updated! You can now sign in.');
        redirect('/login');
    }
}
