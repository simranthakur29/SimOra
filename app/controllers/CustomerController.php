<?php
declare(strict_types=1);

class CustomerController
{
    public function dashboard(): void
    {
        AuthMiddleware::requireRole('customer', 'admin');
        $pdo = Database::getConnection();
        $userId = $_SESSION['user']['id'];

        $stats = [
            'total_orders'   => (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE user_id = {$userId}")->fetchColumn(),
            'pending_orders' => (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE user_id = {$userId} AND order_status IN ('pending','confirmed','processing')")->fetchColumn(),
            'total_spent'    => (float)$pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE user_id = {$userId} AND order_status != 'cancelled'")->fetchColumn(),
        ];

        $recentOrders = $pdo->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 5');
        $recentOrders->execute([$userId]);

        view('customer/dashboard', [
            'pageTitle'    => 'My Account — SimOra',
            'stats'        => $stats,
            'recentOrders' => $recentOrders->fetchAll(),
        ], 'layouts/dashboard');
    }

    public function orders(): void
    {
        AuthMiddleware::requireRole('customer', 'admin');
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
        $stmt->execute([$_SESSION['user']['id']]);

        view('customer/orders', [
            'pageTitle' => 'My Orders — SimOra',
            'orders'    => $stmt->fetchAll(),
        ], 'layouts/dashboard');
    }

    public function cancelOrder(): void
    {
        AuthMiddleware::requireRole('customer', 'admin');
        require_csrf();
        $orderId = (int)($_POST['order_id'] ?? 0);
        $pdo = Database::getConnection();

        $stmt = $pdo->prepare('UPDATE orders SET order_status = "cancelled" WHERE id = ? AND user_id = ? AND order_status IN ("pending","confirmed")');
        $stmt->execute([$orderId, $_SESSION['user']['id']]);
        if ($stmt->rowCount() > 0) {
            $pdo->prepare('UPDATE seller_orders SET status = "cancelled" WHERE order_id = ?')->execute([$orderId]);
            flash('success', 'Order cancelled.');
        } else {
            flash('error', 'Order cannot be cancelled at this stage.');
        }
        redirect('/customer/orders');
    }

    public function wishlist(): void
    {
        AuthMiddleware::requireRole('customer', 'admin');
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT p.*, (SELECT image_path FROM product_images pi WHERE pi.product_id = p.id ORDER BY pi.is_primary DESC LIMIT 1) AS primary_image
             FROM wishlist_items wi
             JOIN wishlists w ON wi.wishlist_id = w.id
             JOIN products p ON wi.product_id = p.id
             WHERE w.user_id = ?'
        );
        $stmt->execute([$_SESSION['user']['id']]);

        view('customer/wishlist', [
            'pageTitle' => 'My Wishlist — SimOra',
            'items'     => $stmt->fetchAll(),
        ], 'layouts/dashboard');
    }

    public function toggleWishlist(): void
    {
        if (!is_logged_in()) {
            json_response(['success' => false, 'redirect' => url('/login')], 401);
        }
        require_csrf();
        $productId = (int)($_POST['product_id'] ?? 0);
        $userId = $_SESSION['user']['id'];
        $pdo = Database::getConnection();

        $wStmt = $pdo->prepare('SELECT id FROM wishlists WHERE user_id = ? LIMIT 1');
        $wStmt->execute([$userId]);
        $wishlistId = $wStmt->fetchColumn();
        if (!$wishlistId) {
            $pdo->prepare('INSERT INTO wishlists (user_id) VALUES (?)')->execute([$userId]);
            $wishlistId = (int)$pdo->lastInsertId();
        }

        $exists = $pdo->prepare('SELECT id FROM wishlist_items WHERE wishlist_id = ? AND product_id = ?');
        $exists->execute([$wishlistId, $productId]);
        if ($exists->fetch()) {
            $pdo->prepare('DELETE FROM wishlist_items WHERE wishlist_id = ? AND product_id = ?')->execute([$wishlistId, $productId]);
            json_response(['success' => true, 'in_wishlist' => false]);
        } else {
            $pdo->prepare('INSERT INTO wishlist_items (wishlist_id, product_id) VALUES (?, ?)')->execute([$wishlistId, $productId]);
            json_response(['success' => true, 'in_wishlist' => true]);
        }
    }

    public function profile(): void
    {
        AuthMiddleware::requireRole('customer', 'admin');
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$_SESSION['user']['id']]);

        view('customer/profile', [
            'pageTitle' => 'Profile Settings — SimOra',
            'user'      => $stmt->fetch(),
        ], 'layouts/dashboard');
    }

    public function updateProfile(): void
    {
        AuthMiddleware::requireRole('customer', 'admin');
        require_csrf();
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        if ($name === '') {
            flash('error', 'Name is required.');
            redirect('/customer/profile');
        }

        $pdo = Database::getConnection();
        $pdo->prepare('UPDATE users SET name = ?, phone = ? WHERE id = ?')->execute([$name, $phone, $_SESSION['user']['id']]);
        $_SESSION['user']['name'] = $name;
        flash('success', 'Profile updated.');
        redirect('/customer/profile');
    }

    public function addresses(): void
    {
        AuthMiddleware::requireRole('customer', 'admin');
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC, id DESC');
        $stmt->execute([$_SESSION['user']['id']]);
        view('customer/addresses', [
            'pageTitle' => 'Address Book — SimOra',
            'addresses' => $stmt->fetchAll(),
        ], 'layouts/dashboard');
    }

    public function storeAddress(): void
    {
        AuthMiddleware::requireRole('customer', 'admin');
        require_csrf();
        $pdo = Database::getConnection();
        $pdo->prepare(
            'INSERT INTO addresses (user_id, label, full_name, phone, address_line1, city, state, postal_code) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        )->execute([
            $_SESSION['user']['id'],
            trim($_POST['label'] ?? 'Home'),
            trim($_POST['full_name'] ?? ''),
            trim($_POST['phone'] ?? ''),
            trim($_POST['address_line1'] ?? ''),
            trim($_POST['city'] ?? ''),
            trim($_POST['state'] ?? ''),
            trim($_POST['postal_code'] ?? ''),
        ]);
        flash('success', 'Address saved to your address book.');
        redirect('/customer/addresses');
    }

    public function deleteAddress(): void
    {
        AuthMiddleware::requireRole('customer', 'admin');
        require_csrf();
        $id = (int)($_POST['address_id'] ?? 0);
        $pdo = Database::getConnection();
        $pdo->prepare('DELETE FROM addresses WHERE id = ? AND user_id = ?')->execute([$id, $_SESSION['user']['id']]);
        flash('success', 'Address removed.');
        redirect('/customer/addresses');
    }
}
