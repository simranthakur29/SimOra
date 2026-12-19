<?php
declare(strict_types=1);

session_set_cookie_params([
    'lifetime' => 7200,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

require_once __DIR__ . '/../app/config/env.php';
require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/middleware/AuthMiddleware.php';

// Models & Services
require_once __DIR__ . '/../app/models/Category.php';
require_once __DIR__ . '/../app/models/Product.php';
require_once __DIR__ . '/../app/services/CartService.php';

// Controllers
require_once __DIR__ . '/../app/controllers/HomeController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/ProductController.php';
require_once __DIR__ . '/../app/controllers/CartController.php';
require_once __DIR__ . '/../app/controllers/CheckoutController.php';
require_once __DIR__ . '/../app/controllers/CustomerController.php';
require_once __DIR__ . '/../app/controllers/SellerController.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$uri = '/' . trim($uri, '/');
if ($uri === '') {
    $uri = '/';
}

// Static Pages
if (in_array($uri, ['/about', '/contact', '/faq', '/privacy', '/terms', '/shipping', '/returns'], true)) {
    (new HomeController())->staticPage(ltrim($uri, '/'));
    exit;
}

// Dynamic Product Detail Route
if ($method === 'GET' && preg_match('#^/product/([a-z0-9-]+)$#', $uri, $m)) {
    (new ProductController())->show($m[1]);
    exit;
}

$routes = [
    'GET' => [
        '/'                  => [HomeController::class, 'index'],
        '/shop'              => [ProductController::class, 'index'],
        '/cart'              => [CartController::class, 'index'],
        '/checkout'          => [CheckoutController::class, 'index'],
        '/login'             => [AuthController::class, 'showLogin'],
        '/admin/login'       => [AuthController::class, 'showAdminLogin'],
        '/register'          => [AuthController::class, 'showRegister'],
        '/seller/register'   => [AuthController::class, 'showSellerRegister'],
        '/logout'            => [AuthController::class, 'logout'],
        '/forgot-password'   => [AuthController::class, 'showForgotPassword'],
        '/reset-password'    => [AuthController::class, 'showResetPassword'],
        '/customer/dashboard'=> [CustomerController::class, 'dashboard'],
        '/customer/orders'   => [CustomerController::class, 'orders'],
        '/customer/wishlist' => [CustomerController::class, 'wishlist'],
        '/customer/addresses'=> [CustomerController::class, 'addresses'],
        '/customer/profile'  => [CustomerController::class, 'profile'],
        '/seller/dashboard'  => [SellerController::class, 'dashboard'],
        '/seller/products'   => [SellerController::class, 'products'],
        '/seller/orders'     => [SellerController::class, 'orders'],
        '/seller/financials' => [SellerController::class, 'financials'],
        '/seller/export-csv' => [SellerController::class, 'exportCsv'],
        '/admin/dashboard'   => [AdminController::class, 'dashboard'],
        '/admin/products'    => [AdminController::class, 'products'],
        '/admin/sellers'     => [AdminController::class, 'sellers'],
        '/admin/users'       => [AdminController::class, 'users'],
        '/admin/categories'  => [AdminController::class, 'categories'],
        '/admin/orders'      => [AdminController::class, 'orders'],
        '/admin/payouts'     => [AdminController::class, 'payouts'],
        '/admin/coupons'     => [AdminController::class, 'coupons'],
        '/admin/settings'    => [AdminController::class, 'settings'],
        '/admin/export-csv'  => [AdminController::class, 'exportCsv'],
    ],
    'POST' => [
        '/login'                   => [AuthController::class, 'login'],
        '/admin/login'             => [AuthController::class, 'login'],
        '/register'                => [AuthController::class, 'register'],
        '/seller/register'         => [AuthController::class, 'registerSeller'],
        '/forgot-password'         => [AuthController::class, 'sendResetLink'],
        '/reset-password'          => [AuthController::class, 'resetPassword'],
        '/cart/add'                => [CartController::class, 'add'],
        '/cart/update'             => [CartController::class, 'update'],
        '/cart/remove'             => [CartController::class, 'remove'],
        '/cart/coupon'             => [CartController::class, 'applyCoupon'],
        '/checkout/place-order'    => [CheckoutController::class, 'placeOrder'],
        '/wishlist/toggle'         => [CustomerController::class, 'toggleWishlist'],
        '/customer/orders/cancel'    => [CustomerController::class, 'cancelOrder'],
        '/customer/addresses/store'  => [CustomerController::class, 'storeAddress'],
        '/customer/addresses/delete' => [CustomerController::class, 'deleteAddress'],
        '/customer/profile'          => [CustomerController::class, 'updateProfile'],
        '/seller/products/store'   => [SellerController::class, 'storeProduct'],
        '/seller/products/delete'  => [SellerController::class, 'deleteProduct'],
        '/seller/orders/status'    => [SellerController::class, 'updateOrderStatus'],
        '/seller/payouts/request'  => [SellerController::class, 'requestPayout'],
        '/admin/sellers/status'    => [AdminController::class, 'updateSellerStatus'],
        '/admin/products/update'   => [AdminController::class, 'updateProduct'],
        '/admin/users/status'      => [AdminController::class, 'toggleUserStatus'],
        '/admin/categories/store'  => [AdminController::class, 'storeCategory'],
        '/admin/payouts/status'    => [AdminController::class, 'updatePayoutStatus'],
        '/admin/coupons/store'     => [AdminController::class, 'storeCoupon'],
        '/admin/settings'          => [AdminController::class, 'saveSettings'],
    ],
];

if (isset($routes[$method][$uri])) {
    [$controllerClass, $action] = $routes[$method][$uri];
    (new $controllerClass())->$action();
    exit;
}

http_response_code(404);
view('frontend/404', ['pageTitle' => '404 Not Found — SimOra']);
