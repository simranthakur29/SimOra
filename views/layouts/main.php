<?php
$cartSummary = CartService::getSummary();
$categories = $categories ?? Category::allActive();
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
  <title><?= e($pageTitle ?? 'SimOra — Premium Multi-Vendor Marketplace') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <link href="<?= asset('css/simora.css') ?>" rel="stylesheet">
</head>
<body>
<div class="sim-shell">
  <!-- Left Violet Category Sidebar (Reference 1) -->
  <aside class="sim-sidebar" id="simSidebar">
    <div>
      <div class="sim-brand">
        <a href="<?= url('/') ?>" class="d-block">
          <div class="mb-1"><i class="fa-solid fa-sparkles" style="color:#d6c5f5"></i></div>
          <div class="sim-brand-logo">SIMORA</div>
          <div class="sim-brand-sub">FASHION &amp; STUDIO</div>
        </a>
      </div>

      <ul class="sim-cat-list">
        <?php foreach ($categories as $cat): ?>
          <li>
            <a href="<?= url('/shop?category=' . urlencode($cat['slug'])) ?>"
               class="sim-cat-link <?= ($_GET['category'] ?? '') === $cat['slug'] ? 'active' : '' ?>">
              <i class="fa-solid <?= e($cat['icon'] ?: 'fa-tag') ?> fa-fw"></i>
              <span><?= e($cat['name']) ?></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div class="sim-promo-card mt-3">
      <div class="promo-tag">NEW SEASON</div>
      <h5>20% OFF</h5>
      <p class="small mb-3" style="color:rgba(255,255,255,0.78)">Use code <strong>SIMORA20</strong> on orders over $50.</p>
      <a href="<?= url('/shop?category=sale') ?>" class="btn btn-light btn-sm rounded-pill px-3 fw-semibold">
        SHOP NOW <i class="fa-solid fa-arrow-right ms-1"></i>
      </a>
    </div>
  </aside>

  <!-- Main Content Area -->
  <div class="sim-main">
    <header class="sim-topbar">
      <div class="d-flex align-items-center gap-3">
        <button class="btn btn-sm btn-outline-secondary d-lg-none" id="simSidebarToggle" aria-label="Toggle Menu">
          <i class="fa-solid fa-bars"></i>
        </button>
        <nav class="sim-nav-links">
          <a href="<?= url('/') ?>" class="<?= $currentUri === '/' ? 'active' : '' ?>">Home</a>
          <a href="<?= url('/shop') ?>" class="<?= str_starts_with($currentUri, '/shop') ? 'active' : '' ?>">Shop</a>
          <a href="<?= url('/shop?category=new-arrivals') ?>">Collections</a>
          <a href="<?= url('/seller/register') ?>">Sell on SimOra</a>
          <a href="<?= url('/about') ?>">About Us</a>
        </nav>
      </div>

      <div class="d-flex align-items-center gap-3">
        <form action="<?= url('/shop') ?>" method="GET" class="sim-search-box">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Search for products...">
        </form>

        <a href="<?= url('/customer/wishlist') ?>" class="sim-icon-btn" title="Wishlist">
          <i class="fa-regular fa-heart"></i>
        </a>

        <?php if (is_logged_in()): ?>
          <?php
            $dashUrl = match ($_SESSION['user']['role']) {
                'admin'  => '/admin/dashboard',
                'seller' => '/seller/dashboard',
                default  => '/customer/dashboard',
            };
          ?>
          <a href="<?= url($dashUrl) ?>" class="sim-icon-btn" title="Dashboard">
            <i class="fa-regular fa-user"></i>
          </a>
        <?php else: ?>
          <a href="<?= url('/login') ?>" class="sim-icon-btn" title="Sign In">
            <i class="fa-regular fa-user"></i>
          </a>
        <?php endif; ?>

        <a href="<?= url('/cart') ?>" class="sim-icon-btn" title="Shopping Bag">
          <i class="fa-solid fa-bag-shopping"></i>
          <span class="sim-badge-count" id="cartBadgeCount"><?= (int)$cartSummary['count'] ?></span>
        </a>
      </div>
    </header>

    <main class="p-3 p-md-4 flex-grow-1">
      <?php if ($successMsg): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4" role="alert">
          <?= e($successMsg) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>
      <?php if ($errorMsg): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4" role="alert">
          <?= e($errorMsg) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <?= $content ?>
    </main>

    <footer class="bg-white border-top mt-5 py-4 px-4">
      <div class="row g-4 align-items-center">
        <div class="col-md-4">
          <div class="fw-bold fs-5" style="font-family:var(--sim-font-serif);letter-spacing:0.1em">SIMORA</div>
          <p class="text-muted small mb-0">Curated multi-vendor fashion &amp; lifestyle marketplace.</p>
        </div>
        <div class="col-md-4 d-flex flex-wrap gap-3 small text-muted justify-content-md-center">
          <a href="<?= url('/about') ?>">About</a>
          <a href="<?= url('/contact') ?>">Contact</a>
          <a href="<?= url('/faq') ?>">FAQ</a>
          <a href="<?= url('/shipping') ?>">Shipping</a>
          <a href="<?= url('/returns') ?>">Returns</a>
          <a href="<?= url('/privacy') ?>">Privacy</a>
          <a href="<?= url('/terms') ?>">Terms</a>
        </div>
        <div class="col-md-4 text-md-end small text-muted">
          &copy; <?= date('Y') ?> SimOra Marketplace. All rights reserved.
        </div>
      </div>
    </footer>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= asset('js/simora.js') ?>"></script>
</body>
</html>
