<h5 class="fw-bold mb-3">My Wishlist</h5>
<div class="row g-3">
  <?php foreach ($items as $product): ?>
    <div class="col-6 col-md-4 col-xl-3">
      <?php require VIEW_PATH . '/components/product-card.php'; ?>
    </div>
  <?php endforeach; ?>
  <?php if (empty($items)): ?>
    <div class="col-12"><div class="dash-kpi-card text-center py-5 text-muted">Your wishlist is empty.</div></div>
  <?php endif; ?>
</div>
