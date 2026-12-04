<?php
declare(strict_types=1);

class SellerController
{
    private function getSellerProfile(): array
    {
        AuthMiddleware::requireRole('seller');
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM seller_profiles WHERE user_id = ? LIMIT 1');
        $stmt->execute([$_SESSION['user']['id']]);
        $seller = $stmt->fetch();
        if (!$seller || $seller['approval_status'] !== 'approved') {
            view('seller/pending', ['pageTitle' => 'Store Pending Approval — SimOra', 'seller' => $seller], 'layouts/dashboard');
            exit;
        }
        return $seller;
    }

    public function dashboard(): void
    {
        $seller = $this->getSellerProfile();
        $sid = (int)$seller['id'];
        $pdo = Database::getConnection();

        $stats = [
            'revenue'        => (float)$pdo->query("SELECT COALESCE(SUM(seller_earning),0) FROM seller_orders WHERE seller_id = {$sid} AND status != 'cancelled'")->fetchColumn(),
            'total_orders'   => (int)$pdo->query("SELECT COUNT(*) FROM seller_orders WHERE seller_id = {$sid}")->fetchColumn(),
            'total_products' => (int)$pdo->query("SELECT COUNT(*) FROM products WHERE seller_id = {$sid}")->fetchColumn(),
            'pending_orders' => (int)$pdo->query("SELECT COUNT(*) FROM seller_orders WHERE seller_id = {$sid} AND status IN ('pending','confirmed','processing')")->fetchColumn(),
        ];

        $recentOrders = $pdo->prepare('SELECT so.*, o.order_number FROM seller_orders so JOIN orders o ON so.order_id = o.id WHERE so.seller_id = ? ORDER BY so.created_at DESC LIMIT 6');
        $recentOrders->execute([$sid]);

        $topProducts = $pdo->prepare('SELECT * FROM products WHERE seller_id = ? ORDER BY sales_count DESC LIMIT 5');
        $topProducts->execute([$sid]);

        view('seller/dashboard', [
            'pageTitle'    => 'Seller Dashboard — SimOra',
            'seller'       => $seller,
            'stats'        => $stats,
            'recentOrders' => $recentOrders->fetchAll(),
            'topProducts'  => $topProducts->fetchAll(),
        ], 'layouts/dashboard');
    }

    public function products(): void
    {
        $seller = $this->getSellerProfile();
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT p.*, c.name AS category_name,
                    (SELECT image_path FROM product_images pi WHERE pi.product_id = p.id ORDER BY pi.is_primary DESC LIMIT 1) AS primary_image
             FROM products p JOIN categories c ON p.category_id = c.id
             WHERE p.seller_id = ? ORDER BY p.created_at DESC'
        );
        $stmt->execute([$seller['id']]);

        view('seller/products', [
            'pageTitle'  => 'My Products — SimOra Seller',
            'seller'     => $seller,
            'products'   => $stmt->fetchAll(),
            'categories' => Category::allActive(),
        ], 'layouts/dashboard');
    }

    public function storeProduct(): void
    {
        $seller = $this->getSellerProfile();
        require_csrf();

        $name = trim($_POST['name'] ?? '');
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $regularPrice = (float)($_POST['regular_price'] ?? 0);
        $salePrice = $_POST['sale_price'] !== '' ? (float)$_POST['sale_price'] : null;
        $stockQty = max(0, (int)($_POST['stock_qty'] ?? 0));
        $shortDesc = trim($_POST['short_description'] ?? '');
        $desc = trim($_POST['description'] ?? '');

        if ($name === '' || $categoryId <= 0 || $regularPrice <= 0) {
            flash('error', 'Please provide product name, category, and valid price.');
            redirect('/seller/products');
        }

        $pdo = Database::getConnection();
        $slug = slugify($name) . '-' . rand(100, 999);
        $sku = 'SIM-' . strtoupper(bin2hex(random_bytes(3)));

        $stmt = $pdo->prepare(
            'INSERT INTO products (seller_id, category_id, name, slug, sku, brand, short_description, description, regular_price, sale_price, stock_qty, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "active")'
        );
        $stmt->execute([$seller['id'], $categoryId, $name, $slug, $sku, $seller['store_name'], $shortDesc, $desc, $regularPrice, $salePrice, $stockQty]);
        $productId = (int)$pdo->lastInsertId();

        if (!empty($_FILES['image']['name'])) {
            $imgPath = upload_file($_FILES['image'], 'products');
            if ($imgPath) {
                $pdo->prepare('INSERT INTO product_images (product_id, image_path, is_primary) VALUES (?, ?, 1)')->execute([$productId, $imgPath]);
            }
        }

        flash('success', 'Product published successfully!');
        redirect('/seller/products');
    }

    public function deleteProduct(): void
    {
        $seller = $this->getSellerProfile();
        require_csrf();
        $productId = (int)($_POST['product_id'] ?? 0);
        $pdo = Database::getConnection();
        $pdo->prepare('DELETE FROM products WHERE id = ? AND seller_id = ?')->execute([$productId, $seller['id']]);
        flash('success', 'Product removed.');
        redirect('/seller/products');
    }

    public function orders(): void
    {
        $seller = $this->getSellerProfile();
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT so.*, o.order_number, o.payment_method FROM seller_orders so JOIN orders o ON so.order_id = o.id WHERE so.seller_id = ? ORDER BY so.created_at DESC');
        $stmt->execute([$seller['id']]);

        view('seller/orders', [
            'pageTitle' => 'Seller Orders — SimOra',
            'seller'    => $seller,
            'orders'    => $stmt->fetchAll(),
        ], 'layouts/dashboard');
    }

    public function updateOrderStatus(): void
    {
        $seller = $this->getSellerProfile();
        require_csrf();
        $soId = (int)($_POST['seller_order_id'] ?? 0);
        $status = $_POST['status'] ?? 'processing';
        $allowed = ['confirmed', 'processing', 'shipped', 'delivered'];
        if (!in_array($status, $allowed, true)) {
            flash('error', 'Invalid status.');
            redirect('/seller/orders');
        }

        $pdo = Database::getConnection();
        $pdo->prepare('UPDATE seller_orders SET status = ? WHERE id = ? AND seller_id = ?')->execute([$status, $soId, $seller['id']]);
        flash('success', 'Order status updated.');
        redirect('/seller/orders');
    }

    public function financials(): void
    {
        $seller = $this->getSellerProfile();
        $sid = (int)$seller['id'];
        $pdo = Database::getConnection();

        $totalEarned = (float)$pdo->query("SELECT COALESCE(SUM(seller_earning),0) FROM seller_orders WHERE seller_id = {$sid} AND status != 'cancelled'")->fetchColumn();
        $paidOut = (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM seller_payouts WHERE seller_id = {$sid} AND status IN ('approved','paid')")->fetchColumn();

        $payouts = $pdo->prepare('SELECT * FROM seller_payouts WHERE seller_id = ? ORDER BY created_at DESC');
        $payouts->execute([$sid]);

        view('seller/financials', [
            'pageTitle'   => 'Financials & Payouts — SimOra',
            'seller'      => $seller,
            'totalEarned' => $totalEarned,
            'available'   => max(0, $totalEarned - $paidOut),
            'payouts'     => $payouts->fetchAll(),
        ], 'layouts/dashboard');
    }

    public function requestPayout(): void
    {
        $seller = $this->getSellerProfile();
        require_csrf();
        $amount = (float)($_POST['amount'] ?? 0);
        if ($amount <= 0) {
            flash('error', 'Enter a valid payout amount.');
            redirect('/seller/financials');
        }
        $pdo = Database::getConnection();
        $pdo->prepare('INSERT INTO seller_payouts (seller_id, amount, status) VALUES (?, ?, "pending")')->execute([$seller['id'], $amount]);
        flash('success', 'Payout request submitted for admin approval.');
        redirect('/seller/financials');
    }

    public function exportCsv(): void
    {
        $seller = $this->getSellerProfile();
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT suborder_number, subtotal, commission_amount, seller_earning, status, created_at FROM seller_orders WHERE seller_id = ? ORDER BY created_at DESC');
        $stmt->execute([$seller['id']]);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="simora-seller-sales-' . date('Y-m-d') . '.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Suborder', 'Subtotal', 'Commission', 'Net Earning', 'Status', 'Date']);
        while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
            fputcsv($out, $row);
        }
        fclose($out);
        exit;
    }
}
