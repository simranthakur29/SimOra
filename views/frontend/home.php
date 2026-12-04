<!-- Hero Banner (Reference 1: SimOra) -->
<section class="sim-hero mb-4">
  <div>
    <div class="sim-hero-eyebrow">NEW COLLECTION</div>
    <h1 class="sim-hero-title">Elevate Your<br><span>Everyday Style</span></h1>
    <p class="text-muted mb-4" style="max-width:420px;">
      Timeless pieces crafted for comfort, designed for you by independent luxury &amp; lifestyle studios.
    </p>
    <div class="d-flex flex-wrap gap-3 mb-4">
      <a href="<?= url('/shop') ?>" class="sim-btn-primary">
        SHOP NOW <i class="fa-solid fa-arrow-right"></i>
      </a>
      <a href="<?= url('/shop?category=new-arrivals') ?>" class="sim-btn-outline">
        EXPLORE LOOKBOOK
      </a>
    </div>
    <div class="d-flex flex-wrap gap-4 small text-muted pt-2">
      <div><i class="fa-solid fa-truck me-1" style="color:var(--sim-accent)"></i> Free Shipping over $99</div>
      <div><i class="fa-solid fa-rotate-left me-1" style="color:var(--sim-accent)"></i> 30-day Easy Returns</div>
      <div><i class="fa-solid fa-shield-halved me-1" style="color:var(--sim-accent)"></i> 100% Secure Checkout</div>
    </div>
  </div>
  <div class="text-center position-relative">
    <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=700&q=80"
         alt="SimOra New Collection"
         class="img-fluid rounded-4 shadow-sm"
         style="max-height:360px;object-fit:cover;width:100%;">
  </div>
</section>

<!-- Featured Products -->
<section class="mb-5">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h4 class="fw-bold mb-0">Featured Collection</h4>
    <a href="<?= url('/shop') ?>" class="small fw-semibold" style="color:var(--sim-accent)">View All <i class="fa-solid fa-arrow-right ms-1"></i></a>
  </div>
  <div class="row g-3 g-md-4">
    <?php foreach ($featured as $product): ?>
      <div class="col-6 col-md-4 col-xl-3">
        <?php require VIEW_PATH . '/components/product-card.php'; ?>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- Featured Sellers -->
<section class="mb-5">
  <h4 class="fw-bold mb-3">Featured Studios</h4>
  <div class="row g-3">
    <?php foreach ($sellers as $seller): ?>
      <div class="col-md-6 col-xl-3">
        <div class="dash-kpi-card h-100">
          <div class="d-flex align-items-center gap-3 mb-2">
            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width:44px;height:44px;background:var(--sim-accent)">
              <?= strtoupper(substr($seller['store_name'], 0, 1)) ?>
            </div>
            <div>
              <div class="fw-bold"><?= e($seller['store_name']) ?></div>
              <div class="small text-warning"><i class="fa-solid fa-star"></i> <?= number_format((float)$seller['rating_avg'], 1) ?></div>
            </div>
          </div>
          <p class="small text-muted mb-0"><?= e($seller['store_description'] ?? '') ?></p>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- Trust & Newsletter Strip -->
<section class="bg-white border rounded-4 p-4">
  <div class="row g-3 align-items-center">
    <div class="col-md-3">
      <div class="fw-bold small"><i class="fa-solid fa-bag-shopping me-2" style="color:var(--sim-accent)"></i>Curated Collections</div>
      <div class="text-muted small">Handpicked styles for you</div>
    </div>
    <div class="col-md-3">
      <div class="fw-bold small"><i class="fa-solid fa-award me-2" style="color:var(--sim-accent)"></i>Premium Quality</div>
      <div class="text-muted small">Crafted with care</div>
    </div>
    <div class="col-md-6">
      <form class="d-flex gap-2" onsubmit="event.preventDefault(); Swal.fire('Subscribed!', 'Welcome to the SimOra insiders list.', 'success');">
        <input type="email" class="form-control rounded-pill" placeholder="Be the first to know — enter your email" required>
        <button class="sim-btn-primary" type="submit"><i class="fa-solid fa-arrow-right"></i></button>
      </form>
    </div>
  </div>
</section>
