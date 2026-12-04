<?php
declare(strict_types=1);

class CartService
{
    public static function getOrCreateCartId(): int
    {
        $pdo = Database::getConnection();
        $userId = $_SESSION['user']['id'] ?? null;
        $sessionId = session_id();

        if ($userId) {
            $stmt = $pdo->prepare('SELECT id FROM carts WHERE user_id = ? LIMIT 1');
            $stmt->execute([$userId]);
            $id = $stmt->fetchColumn();
            if ($id) {
                return (int)$id;
            }
            $pdo->prepare('INSERT INTO carts (user_id, session_id) VALUES (?, ?)')->execute([$userId, $sessionId]);
            return (int)$pdo->lastInsertId();
        }

        $stmt = $pdo->prepare('SELECT id FROM carts WHERE session_id = ? AND user_id IS NULL LIMIT 1');
        $stmt->execute([$sessionId]);
        $id = $stmt->fetchColumn();
        if ($id) {
            return (int)$id;
        }
        $pdo->prepare('INSERT INTO carts (session_id) VALUES (?)')->execute([$sessionId]);
        return (int)$pdo->lastInsertId();
    }

    public static function getSummary(): array
    {
        $pdo = Database::getConnection();
        $cartId = self::getOrCreateCartId();

        $stmt = $pdo->prepare(
            'SELECT ci.*, p.name, p.slug, p.seller_id, p.stock_qty, sp.store_name,
                    (SELECT image_path FROM product_images pi WHERE pi.product_id = p.id ORDER BY pi.is_primary DESC LIMIT 1) AS image
             FROM cart_items ci
             JOIN products p ON ci.product_id = p.id
             JOIN seller_profiles sp ON p.seller_id = sp.id
             WHERE ci.cart_id = ?'
        );
        $stmt->execute([$cartId]);
        $items = $stmt->fetchAll();

        $subtotal = 0.0;
        $count = 0;
        foreach ($items as $item) {
            $subtotal += (float)$item['unit_price'] * (int)$item['quantity'];
            $count += (int)$item['quantity'];
        }

        $cartRow = $pdo->prepare('SELECT coupon_code FROM carts WHERE id = ?');
        $cartRow->execute([$cartId]);
        $couponCode = $cartRow->fetchColumn() ?: null;

        $discount = 0.0;
        if ($couponCode && $subtotal > 0) {
            $cStmt = $pdo->prepare('SELECT * FROM coupons WHERE code = ? AND is_active = 1 AND (expires_at IS NULL OR expires_at > NOW()) LIMIT 1');
            $cStmt->execute([$couponCode]);
            $coupon = $cStmt->fetch();
            if ($coupon && $subtotal >= (float)$coupon['min_order_value']) {
                $discount = $coupon['discount_type'] === 'percentage'
                    ? round($subtotal * ((float)$coupon['discount_value'] / 100), 2)
                    : min($subtotal, (float)$coupon['discount_value']);
            }
        }

        $shipping = ($subtotal > 0 && $subtotal < 99.00) ? 9.99 : 0.00;
        $total = max(0, round($subtotal - $discount + $shipping, 2));

        return [
            'cart_id'     => $cartId,
            'items'       => $items,
            'count'       => $count,
            'subtotal'    => round($subtotal, 2),
            'discount'    => round($discount, 2),
            'shipping'    => $shipping,
            'total'       => $total,
            'coupon_code' => $couponCode,
        ];
    }
}
