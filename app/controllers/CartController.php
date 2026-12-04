<?php
declare(strict_types=1);

class CartController
{
    public function index(): void
    {
        $summary = CartService::getSummary();
        view('frontend/cart', [
            'pageTitle' => 'Shopping Cart — SimOra',
            'cart'      => $summary,
        ]);
    }

    public function add(): void
    {
        require_csrf();
        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity = max(1, (int)($_POST['quantity'] ?? 1));

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT id, regular_price, sale_price, stock_qty FROM products WHERE id = ? AND status = "active" LIMIT 1');
        $stmt->execute([$productId]);
        $product = $stmt->fetch();

        if (!$product || (int)$product['stock_qty'] < $quantity) {
            json_response(['success' => false, 'message' => 'Product is unavailable or insufficient stock.'], 400);
        }

        $price = $product['sale_price'] ?: $product['regular_price'];
        $cartId = CartService::getOrCreateCartId();

        $existing = $pdo->prepare('SELECT id, quantity FROM cart_items WHERE cart_id = ? AND product_id = ? LIMIT 1');
        $existing->execute([$cartId, $productId]);
        $row = $existing->fetch();

        if ($row) {
            $newQty = min((int)$product['stock_qty'], (int)$row['quantity'] + $quantity);
            $pdo->prepare('UPDATE cart_items SET quantity = ?, unit_price = ? WHERE id = ?')->execute([$newQty, $price, $row['id']]);
        } else {
            $pdo->prepare('INSERT INTO cart_items (cart_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)')->execute([$cartId, $productId, $quantity, $price]);
        }

        $summary = CartService::getSummary();
        json_response([
            'success'    => true,
            'message'    => 'Added to your SimOra bag!',
            'cart_count' => $summary['count'],
        ]);
    }

    public function update(): void
    {
        require_csrf();
        $itemId = (int)($_POST['item_id'] ?? 0);
        $quantity = max(1, (int)($_POST['quantity'] ?? 1));
        $cartId = CartService::getOrCreateCartId();

        $pdo = Database::getConnection();
        $pdo->prepare('UPDATE cart_items SET quantity = ? WHERE id = ? AND cart_id = ?')->execute([$quantity, $itemId, $cartId]);
        flash('success', 'Cart updated.');
        redirect('/cart');
    }

    public function remove(): void
    {
        require_csrf();
        $itemId = (int)($_POST['item_id'] ?? 0);
        $cartId = CartService::getOrCreateCartId();

        $pdo = Database::getConnection();
        $pdo->prepare('DELETE FROM cart_items WHERE id = ? AND cart_id = ?')->execute([$itemId, $cartId]);
        flash('success', 'Item removed from cart.');
        redirect('/cart');
    }

    public function applyCoupon(): void
    {
        require_csrf();
        $code = strtoupper(trim($_POST['coupon_code'] ?? ''));
        $cartId = CartService::getOrCreateCartId();
        $pdo = Database::getConnection();

        $stmt = $pdo->prepare('SELECT * FROM coupons WHERE code = ? AND is_active = 1 AND (expires_at IS NULL OR expires_at > NOW()) LIMIT 1');
        $stmt->execute([$code]);
        if (!$stmt->fetch()) {
            flash('error', 'Invalid or expired coupon code.');
            redirect('/cart');
        }

        $pdo->prepare('UPDATE carts SET coupon_code = ? WHERE id = ?')->execute([$code, $cartId]);
        flash('success', "Coupon {$code} applied!");
        redirect('/cart');
    }
}
