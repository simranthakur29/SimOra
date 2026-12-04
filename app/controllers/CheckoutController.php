<?php
declare(strict_types=1);

class CheckoutController
{
    public function index(): void
    {
        AuthMiddleware::requireAuth();
        $cart = CartService::getSummary();
        if (empty($cart['items'])) {
            flash('error', 'Your cart is empty.');
            redirect('/shop');
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC, id DESC');
        $stmt->execute([$_SESSION['user']['id']]);
        $addresses = $stmt->fetchAll();

        view('frontend/checkout', [
            'pageTitle' => 'Checkout — SimOra',
            'cart'      => $cart,
            'addresses' => $addresses,
        ]);
    }

    public function placeOrder(): void
    {
        AuthMiddleware::requireAuth();
        require_csrf();

        $cart = CartService::getSummary();
        if (empty($cart['items'])) {
            flash('error', 'Your cart is empty.');
            redirect('/shop');
        }

        $fullName = trim($_POST['full_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address1 = trim($_POST['address_line1'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $state = trim($_POST['state'] ?? '');
        $postal = trim($_POST['postal_code'] ?? '');
        $paymentMethod = in_array($_POST['payment_method'] ?? 'cod', ['cod', 'mock_gateway'], true)
            ? $_POST['payment_method']
            : 'cod';

        if ($fullName === '' || $address1 === '' || $city === '' || $postal === '') {
            flash('error', 'Please complete your shipping address.');
            redirect('/checkout');
        }

        $shippingJson = json_encode([
            'full_name' => $fullName,
            'phone' => $phone,
            'address_line1' => $address1,
            'city' => $city,
            'state' => $state,
            'postal_code' => $postal,
        ], JSON_UNESCAPED_UNICODE);

        $pdo = Database::getConnection();
        $globalRate = (float)($pdo->query("SELECT setting_value FROM settings WHERE setting_key = 'global_commission_rate'")->fetchColumn() ?: 10.0);

        try {
            $pdo->beginTransaction();

            $orderNumber = 'SIM-' . strtoupper(bin2hex(random_bytes(4)));
            $paymentStatus = $paymentMethod === 'mock_gateway' ? 'paid' : 'pending';
            $orderStatus = $paymentMethod === 'mock_gateway' ? 'confirmed' : 'pending';

            $stmt = $pdo->prepare(
                'INSERT INTO orders (order_number, user_id, subtotal, discount_amount, shipping_amount, total_amount, coupon_code, payment_method, payment_status, order_status, shipping_address, billing_address)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $orderNumber,
                $_SESSION['user']['id'],
                $cart['subtotal'],
                $cart['discount'],
                $cart['shipping'],
                $cart['total'],
                $cart['coupon_code'],
                $paymentMethod,
                $paymentStatus,
                $orderStatus,
                $shippingJson,
                $shippingJson,
            ]);
            $orderId = (int)$pdo->lastInsertId();

            // Group items by seller
            $bySeller = [];
            foreach ($cart['items'] as $item) {
                $bySeller[(int)$item['seller_id']][] = $item;
            }

            foreach ($bySeller as $sellerId => $items) {
                $sellerSubtotal = 0.0;
                foreach ($items as $it) {
                    $sellerSubtotal += (float)$it['unit_price'] * (int)$it['quantity'];
                }
                $rateStmt = $pdo->prepare('SELECT commission_rate FROM seller_profiles WHERE id = ?');
                $rateStmt->execute([$sellerId]);
                $customRate = $rateStmt->fetchColumn();
                $rate = $customRate !== false && $customRate !== null ? (float)$customRate : $globalRate;

                $commissionAmt = round($sellerSubtotal * ($rate / 100), 2);
                $sellerEarning = round($sellerSubtotal - $commissionAmt, 2);
                $suborderNum = $orderNumber . '-S' . $sellerId;

                $soStmt = $pdo->prepare(
                    'INSERT INTO seller_orders (order_id, seller_id, suborder_number, subtotal, commission_rate, commission_amount, seller_earning, status)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $soStmt->execute([$orderId, $sellerId, $suborderNum, $sellerSubtotal, $rate, $commissionAmt, $sellerEarning, $orderStatus]);
                $sellerOrderId = (int)$pdo->lastInsertId();

                foreach ($items as $it) {
                    $lineTotal = round((float)$it['unit_price'] * (int)$it['quantity'], 2);
                    $pdo->prepare(
                        'INSERT INTO order_items (seller_order_id, product_id, product_name, quantity, unit_price, total_price)
                         VALUES (?, ?, ?, ?, ?, ?)'
                    )->execute([$sellerOrderId, $it['product_id'], $it['name'], $it['quantity'], $it['unit_price'], $lineTotal]);

                    $pdo->prepare('UPDATE products SET stock_qty = GREATEST(0, stock_qty - ?), sales_count = sales_count + ? WHERE id = ?')
                        ->execute([$it['quantity'], $it['quantity'], $it['product_id']]);
                }

                $pdo->prepare('INSERT INTO commissions (seller_order_id, seller_id, order_amount, commission_rate, commission_amount) VALUES (?, ?, ?, ?, ?)')
                    ->execute([$sellerOrderId, $sellerId, $sellerSubtotal, $rate, $commissionAmt]);
            }

            $txRef = $paymentMethod === 'mock_gateway' ? 'MOCK-' . strtoupper(bin2hex(random_bytes(5))) : null;
            $pdo->prepare('INSERT INTO payments (order_id, gateway, transaction_ref, amount, status) VALUES (?, ?, ?, ?, ?)')
                ->execute([$orderId, $paymentMethod, $txRef, $cart['total'], $paymentMethod === 'mock_gateway' ? 'completed' : 'pending']);

            // Clear cart
            $pdo->prepare('DELETE FROM cart_items WHERE cart_id = ?')->execute([$cart['cart_id']]);
            $pdo->prepare('UPDATE carts SET coupon_code = NULL WHERE id = ?')->execute([$cart['cart_id']]);

            $pdo->commit();
            flash('success', "Order {$orderNumber} placed successfully!");
            redirect('/customer/orders');
        } catch (Throwable $e) {
            $pdo->rollBack();
            error_log('Checkout Error: ' . $e->getMessage());
            flash('error', 'Could not complete your order. Please try again.');
            redirect('/checkout');
        }
    }
}
