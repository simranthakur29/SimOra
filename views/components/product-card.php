<?php
/** @var array $product */
$price = $product['sale_price'] ?: $product['regular_price'];
$img = $product['primary_image'] ?: 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=600&q=80';
?>
<div class="sim-ref-card">
  <div class="sim-ref-card-img">
    <a href="<?= url('/product/' . urlencode($product['slug'])) ?>" class="d-block h-100">
      <img src="<?= e($img) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
    </a>
    <?php if (!empty($product['is_new_arrival'])): ?>
      <span class="sim-badge-new">NEW</span>
    <?php endif; ?>
  </div>
  <div class="sim-ref-card-body">
    <div class="d-flex justify-content-between align-items-start gap-2">
      <a href="<?= url('/product/' . urlencode($product['slug'])) ?>" class="sim-product-title">
        <?= e($product['name']) ?>
      </a>
      <button type="button" class="btn btn-link p-0 text-muted js-toggle-wishlist" data-product-id="<?= (int)$product['id'] ?>" title="Save to Wishlist">
        <i class="fa-regular fa-heart"></i>
      </button>
    </div>
    <p class="sim-product-desc mb-2"><?= e($product['short_description'] ?? '') ?></p>
    <div class="d-flex align-items-center gap-1 mb-2 small text-warning">
      <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
      <span class="text-muted ms-1">(<?= (int)$product['rating_count'] ?>)</span>
    </div>
    <div class="fw-bold fs-6 mb-2"><?= format_price($price) ?></div>
    <div class="mt-auto d-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center gap-1">
        <span class="rounded-circle d-inline-block" style="width:12px;height:12px;background:#b39ddb;"></span>
        <span class="rounded-circle d-inline-block" style="width:12px;height:12px;background:#6b7280;"></span>
        <span class="rounded-circle d-inline-block" style="width:12px;height:12px;background:#1e293b;"></span>
      </div>
      <button type="button" class="sim-cart-circle-btn js-add-to-cart" data-product-id="<?= (int)$product['id'] ?>" title="Add to Bag">
        <i class="fa-solid fa-bag-shopping"></i>
      </button>
    </div>
  </div>
</div>
