<?php
declare(strict_types=1);

class AdminController
{
    public function dashboard(): void
    {
        AuthMiddleware::requireRole('admin');
        $pdo = Database::getConnection();

        $stats = [
            'customers'       => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn(),
            'sellers'         => (int)$pdo->query("SELECT COUNT(*) FROM seller_profiles WHERE approval_status = 'approved'")->fetchColumn(),
            'pending_sellers' => (int)$pdo->query("SELECT COUNT(*) FROM seller_profiles WHERE approval_status = 'pending'")->fetchColumn(),
            'products'        => (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn(),
            'orders'          => (int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
            'revenue'         => (float)$pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE order_status != 'cancelled'")->fetchColumn(),
            'commission'      => (float)$pdo->query("SELECT COALESCE(SUM(commission_amount),0) FROM commissions")->fetchColumn(),
        ];

        $recentOrders = $pdo->query('SELECT o.*, u.name AS customer_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 6')->fetchAll();
        $pendingSellers = $pdo->query('SELECT * FROM seller_profiles WHERE approval_status = "pending" ORDER BY created_at DESC LIMIT 5')->fetchAll();

        view('admin/dashboard', [
            'pageTitle'      => 'Super Admin — SimOra',
            'stats'          => $stats,
            'recentOrders'   => $recentOrders,
            'pendingSellers' => $pendingSellers,
        ], 'layouts/dashboard');
    }

    public function sellers(): void
    {
        AuthMiddleware::requireRole('admin');
        $pdo = Database::getConnection();
        $sellers = $pdo->query('SELECT sp.*, u.email, u.status AS user_status FROM seller_profiles sp JOIN users u ON sp.user_id = u.id ORDER BY sp.created_at DESC')->fetchAll();

        view('admin/sellers', [
            'pageTitle' => 'Seller Management — SimOra Admin',
            'sellers'   => $sellers,
        ], 'layouts/dashboard');
    }

    public function updateSellerStatus(): void
    {
        AuthMiddleware::requireRole('admin');
        require_csrf();
        $sellerId = (int)($_POST['seller_id'] ?? 0);
        $status = $_POST['approval_status'] ?? 'pending';
        if (!in_array($status, ['approved', 'rejected', 'suspended'], true)) {
            flash('error', 'Invalid status.');
            redirect('/admin/sellers');
        }

        $pdo = Database::getConnection();
        $isVisible = $status === 'approved' ? 1 : 0;
        $userStatus = $status === 'approved' ? 'active' : $status;

        $pdo->prepare('UPDATE seller_profiles SET approval_status = ?, is_visible = ? WHERE id = ?')->execute([$status, $isVisible, $sellerId]);
        $userId = (int)$pdo->query("SELECT user_id FROM seller_profiles WHERE id = {$sellerId}")->fetchColumn();
        if ($userId) {
            $pdo->prepare('UPDATE users SET status = ? WHERE id = ?')->execute([$userStatus, $userId]);
        }

        log_activity((int)$_SESSION['user']['id'], 'admin_seller_' . $status, 'seller', $sellerId);
        flash('success', 'Seller status updated to ' . ucfirst($status) . '.');
        redirect('/admin/sellers');
    }

    public function users(): void
    {
        AuthMiddleware::requireRole('admin');
        $pdo = Database::getConnection();
        $users = $pdo->query('SELECT * FROM users ORDER BY created_at DESC')->fetchAll();

        view('admin/users', [
            'pageTitle' => 'User Management — SimOra Admin',
            'users'     => $users,
        ], 'layouts/dashboard');
    }

    public function toggleUserStatus(): void
    {
        AuthMiddleware::requireRole('admin');
        require_csrf();
        $userId = (int)($_POST['user_id'] ?? 0);
        $status = $_POST['status'] === 'active' ? 'active' : 'suspended';
        $pdo = Database::getConnection();
        $pdo->prepare('UPDATE users SET status = ? WHERE id = ? AND role != "admin"')->execute([$status, $userId]);
        flash('success', 'User status updated.');
        redirect('/admin/users');
    }

    public function categories(): void
    {
        AuthMiddleware::requireRole('admin');
        $pdo = Database::getConnection();
        $categories = $pdo->query('SELECT * FROM categories ORDER BY sort_order ASC, name ASC')->fetchAll();

        view('admin/categories', [
            'pageTitle'  => 'Categories — SimOra Admin',
            'categories' => $categories,
        ], 'layouts/dashboard');
    }

    public function storeCategory(): void
    {
        AuthMiddleware::requireRole('admin');
        require_csrf();
        $name = trim($_POST['name'] ?? '');
        $icon = trim($_POST['icon'] ?? 'fa-tag');
        if ($name === '') {
            flash('error', 'Category name is required.');
            redirect('/admin/categories');
        }
        $pdo = Database::getConnection();
        $pdo->prepare('INSERT INTO categories (name, slug, icon) VALUES (?, ?, ?)')->execute([$name, slugify($name), $icon]);
        flash('success', 'Category created.');
        redirect('/admin/categories');
    }

    public function orders(): void
    {
        AuthMiddleware::requireRole('admin');
        $pdo = Database::getConnection();
        $orders = $pdo->query('SELECT o.*, u.name AS customer_name, u.email AS customer_email FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC')->fetchAll();

        view('admin/orders', [
            'pageTitle' => 'All Orders — SimOra Admin',
            'orders'    => $orders,
        ], 'layouts/dashboard');
    }

    public function payouts(): void
    {
        AuthMiddleware::requireRole('admin');
        $pdo = Database::getConnection();
        $payouts = $pdo->query('SELECT sp_out.*, sp.store_name FROM seller_payouts sp_out JOIN seller_profiles sp ON sp_out.seller_id = sp.id ORDER BY sp_out.created_at DESC')->fetchAll();

        view('admin/payouts', [
            'pageTitle' => 'Payouts — SimOra Admin',
            'payouts'   => $payouts,
        ], 'layouts/dashboard');
    }

    public function updatePayoutStatus(): void
    {
        AuthMiddleware::requireRole('admin');
        require_csrf();
        $payoutId = (int)($_POST['payout_id'] ?? 0);
        $status = in_array($_POST['status'] ?? '', ['approved', 'rejected', 'paid'], true) ? $_POST['status'] : 'pending';
        $pdo = Database::getConnection();
        $pdo->prepare('UPDATE seller_payouts SET status = ?, processed_at = NOW() WHERE id = ?')->execute([$status, $payoutId]);
        flash('success', 'Payout updated.');
        redirect('/admin/payouts');
    }

    public function coupons(): void
    {
        AuthMiddleware::requireRole('admin');
        $pdo = Database::getConnection();
        $coupons = $pdo->query('SELECT * FROM coupons ORDER BY created_at DESC')->fetchAll();

        view('admin/coupons', [
            'pageTitle' => 'Coupons — SimOra Admin',
            'coupons'   => $coupons,
        ], 'layouts/dashboard');
    }

    public function storeCoupon(): void
    {
        AuthMiddleware::requireRole('admin');
        require_csrf();
        $code = strtoupper(trim($_POST['code'] ?? ''));
        $type = $_POST['discount_type'] === 'fixed' ? 'fixed' : 'percentage';
        $value = (float)($_POST['discount_value'] ?? 0);
        $minOrder = (float)($_POST['min_order_value'] ?? 0);

        if ($code === '' || $value <= 0) {
            flash('error', 'Valid coupon code and discount value required.');
            redirect('/admin/coupons');
        }

        $pdo = Database::getConnection();
        $pdo->prepare('INSERT INTO coupons (code, discount_type, discount_value, min_order_value) VALUES (?, ?, ?, ?)')->execute([$code, $type, $value, $minOrder]);
        flash('success', "Coupon {$code} created.");
        redirect('/admin/coupons');
    }

    public function settings(): void
    {
        AuthMiddleware::requireRole('admin');
        $pdo = Database::getConnection();
        $rows = $pdo->query('SELECT setting_key, setting_value FROM settings')->fetchAll();
        $settings = [];
        foreach ($rows as $r) {
            $settings[$r['setting_key']] = $r['setting_value'];
        }

        view('admin/settings', [
            'pageTitle' => 'System Settings — SimOra Admin',
            'settings'  => $settings,
        ], 'layouts/dashboard');
    }

    public function saveSettings(): void
    {
        AuthMiddleware::requireRole('admin');
        require_csrf();
        $pdo = Database::getConnection();
        $keys = ['site_name', 'site_tagline', 'support_email', 'global_commission_rate', 'tax_rate', 'free_shipping_threshold', 'flat_shipping_fee', 'maintenance_mode'];
        $stmt = $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
        foreach ($keys as $k) {
            if (isset($_POST[$k])) {
                $stmt->execute([$k, trim((string)$_POST[$k])]);
            }
        }
        flash('success', 'System settings saved.');
        redirect('/admin/settings');
    }

    public function exportCsv(): void
    {
        AuthMiddleware::requireRole('admin');
        $pdo = Database::getConnection();
        $stmt = $pdo->query('SELECT o.order_number, u.name, o.total_amount, o.payment_method, o.order_status, o.created_at FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC');

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="simora-platform-orders-' . date('Y-m-d') . '.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Order #', 'Customer', 'Total', 'Payment', 'Status', 'Date']);
        while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
            fputcsv($out, $row);
        }
        fclose($out);
        exit;
    }
}
