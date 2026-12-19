<?php
$user = current_user();
$role = $user['role'] ?? 'customer';
$currentUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$successMsg = flash('success');
$errorMsg = flash('error');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
  <title><?= e($pageTitle ?? 'Dashboard — SimOra') ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <link href="<?= asset('css/simora.css') ?>" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
</head>
<body class="dash-body">
<div class="sim-shell">
  <aside class="dash-sidebar" id="simSidebar">
    <div>
      <div class="pb-3 mb-3 border-bottom text-center">
        <a href="<?= url('/') ?>">
          <div style="font-family:var(--sim-font-serif);font-size:1.5rem;letter-spacing:0.14em;color:#2b184a;font-weight:700;">SIMORA</div>
          <div class="small text-muted fw-semibold" style="font-size:0.68rem;letter-spacing:0.18em;"><?= strtoupper(e($role)) ?> DASHBOARD</div>
        </a>
      </div>
      <ul class="list-unstyled m-0">
        <?php if ($role === 'admin'): ?>
          <li><a href="<?= url('/admin/dashboard') ?>" class="dash-nav-link <?= $currentUri === '/admin/dashboard' ? 'active' : '' ?>"><i class="fa-solid fa-chart-pie fa-fw"></i> Dashboard</a></li>
          <li><a href="<?= url('/admin/products') ?>" class="dash-nav-link <?= $currentUri === '/admin/products' ? 'active' : '' ?>"><i class="fa-solid fa-boxes-stacked fa-fw"></i> Products</a></li>
          <li><a href="<?= url('/admin/sellers') ?>" class="dash-nav-link <?= $currentUri === '/admin/sellers' ? 'active' : '' ?>"><i class="fa-solid fa-store fa-fw"></i> Sellers</a></li>
          <li><a href="<?= url('/admin/users') ?>" class="dash-nav-link <?= $currentUri === '/admin/users' ? 'active' : '' ?>"><i class="fa-solid fa-users fa-fw"></i> Users</a></li>
          <li><a href="<?= url('/admin/categories') ?>" class="dash-nav-link <?= $currentUri === '/admin/categories' ? 'active' : '' ?>"><i class="fa-solid fa-layer-group fa-fw"></i> Categories</a></li>
          <li><a href="<?= url('/admin/orders') ?>" class="dash-nav-link <?= $currentUri === '/admin/orders' ? 'active' : '' ?>"><i class="fa-solid fa-bag-shopping fa-fw"></i> Orders</a></li>
          <li><a href="<?= url('/admin/payouts') ?>" class="dash-nav-link <?= $currentUri === '/admin/payouts' ? 'active' : '' ?>"><i class="fa-solid fa-money-bill-transfer fa-fw"></i> Payouts</a></li>
          <li><a href="<?= url('/admin/coupons') ?>" class="dash-nav-link <?= $currentUri === '/admin/coupons' ? 'active' : '' ?>"><i class="fa-solid fa-ticket fa-fw"></i> Coupons</a></li>
          <li><a href="<?= url('/admin/settings') ?>" class="dash-nav-link <?= $currentUri === '/admin/settings' ? 'active' : '' ?>"><i class="fa-solid fa-gear fa-fw"></i> Settings</a></li>
        <?php elseif ($role === 'seller'): ?>
          <li><a href="<?= url('/seller/dashboard') ?>" class="dash-nav-link <?= $currentUri === '/seller/dashboard' ? 'active' : '' ?>"><i class="fa-solid fa-chart-line fa-fw"></i> Dashboard</a></li>
          <li><a href="<?= url('/seller/products') ?>" class="dash-nav-link <?= $currentUri === '/seller/products' ? 'active' : '' ?>"><i class="fa-solid fa-box-open fa-fw"></i> Products</a></li>
          <li><a href="<?= url('/seller/orders') ?>" class="dash-nav-link <?= $currentUri === '/seller/orders' ? 'active' : '' ?>"><i class="fa-solid fa-truck-fast fa-fw"></i> Orders</a></li>
          <li><a href="<?= url('/seller/financials') ?>" class="dash-nav-link <?= $currentUri === '/seller/financials' ? 'active' : '' ?>"><i class="fa-solid fa-wallet fa-fw"></i> Financials</a></li>
        <?php else: ?>
          <li><a href="<?= url('/customer/dashboard') ?>" class="dash-nav-link <?= $currentUri === '/customer/dashboard' ? 'active' : '' ?>"><i class="fa-solid fa-house fa-fw"></i> Dashboard</a></li>
          <li><a href="<?= url('/customer/orders') ?>" class="dash-nav-link <?= $currentUri === '/customer/orders' ? 'active' : '' ?>"><i class="fa-solid fa-box fa-fw"></i> My Orders</a></li>
          <li><a href="<?= url('/customer/wishlist') ?>" class="dash-nav-link <?= $currentUri === '/customer/wishlist' ? 'active' : '' ?>"><i class="fa-solid fa-heart fa-fw"></i> Wishlist</a></li>
          <li><a href="<?= url('/customer/addresses') ?>" class="dash-nav-link <?= $currentUri === '/customer/addresses' ? 'active' : '' ?>"><i class="fa-solid fa-location-dot fa-fw"></i> Addresses</a></li>
          <li><a href="<?= url('/customer/profile') ?>" class="dash-nav-link <?= $currentUri === '/customer/profile' ? 'active' : '' ?>"><i class="fa-solid fa-user-gear fa-fw"></i> Profile</a></li>
        <?php endif; ?>
        <li class="mt-3 pt-3 border-top">
          <a href="<?= url('/') ?>" class="dash-nav-link"><i class="fa-solid fa-arrow-left fa-fw"></i> Storefront</a>
        </li>
        <li>
          <a href="<?= url('/logout') ?>" class="dash-nav-link text-danger"><i class="fa-solid fa-right-from-bracket fa-fw"></i> Sign Out</a>
        </li>
      </ul>
    </div>
  </aside>

  <div class="sim-main">
    <header class="sim-topbar">
      <div class="d-flex align-items-center gap-3">
        <button class="btn btn-sm btn-outline-secondary d-lg-none" id="simSidebarToggle"><i class="fa-solid fa-bars"></i></button>
        <h5 class="mb-0 fw-bold">Welcome back, <?= e($user['name'] ?? 'User') ?></h5>
      </div>
      <div class="d-flex align-items-center gap-3">
        <span class="badge rounded-pill text-bg-light border px-3 py-2"><?= strtoupper(e($role)) ?></span>
      </div>
    </header>

    <main class="p-3 p-md-4 flex-grow-1">
      <?php if ($successMsg): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4"><?= e($successMsg) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
      <?php endif; ?>
      <?php if ($errorMsg): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4"><?= e($errorMsg) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
      <?php endif; ?>
      <?= $content ?>
    </main>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset('js/simora.js') ?>"></script>
</body>
</html>
