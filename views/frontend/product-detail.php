<?php
$price = $product['sale_price'] ?: $product['regular_price'];
$primaryImg = $product['images'][0]['image_path'] ?? 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=600&q=80';
?>
<div class="row g-4 bg-white rounded-4 border p-3 p-md-4 mb-5">
  <div class="col-md-6">
    <img src="<?= e($primaryImg) ?>" alt="<?= e($product['name']) ?>" class="img-fluid rounded-4 w-100" style="max-height:480px;object-fit:cover;">
  </div>
  <div class="col-md-6 d-flex flex-column">
    <div class="small text-uppercase fw-semibold mb-1" style="color:var(--sim-accent)"><?= e($product['category_name']) ?> &bull; <?= e($product['store_name']) ?></div>
    <h2 class="fw-bold mb-2"><?= e($product['name']) ?></h2>
    <div class="d-flex align-items-center gap-2 mb-3">
      <span class="text-warning"><i class="fa-solid fa-star"></i> <?= number_format((float)$product['rating_avg'], 1) ?></span>
      <span class="text-muted small">(<?= (int)$product['rating_count'] ?> reviews)</span>
      <span class="badge rounded-pill <?= $product['stock_qty'] > 0 ? 'text-bg-success' : 'text-bg-danger' ?>">
        <?= $product['stock_qty'] > 0 ? 'In Stock (' . (int)$product['stock_qty'] . ')' : 'Out of Stock' ?>
      </span>
    </div>

    <div class="mb-3">
      <span class="fs-3 fw-bold"><?= format_price($price) ?></span>
      <?php if (!empty($product['sale_price']) && $product['sale_price'] < $product['regular_price']): ?>
        <span class="text-muted text-decoration-line-through ms-2"><?= format_price($product['regular_price']) ?></span>
      <?php endif; ?>
    </div>

    <p class="text-muted"><?= e($product['description'] ?: $product['short_description']) ?></p>

    <div class="d-flex align-items-center gap-3 my-3">
      <label class="small fw-semibold">Qty</label>
      <input type="number" id="productQty" value="1" min="1" max="<?= max(1, (int)$product['stock_qty']) ?>" class="form-control rounded-pill" style="width:90px;">
      <button type="button" class="sim-btn-primary js-add-to-cart" data-product-id="<?= (int)$product['id'] ?>" <?= $product['stock_qty'] <= 0 ? 'disabled' : '' ?>>
        <i class="fa-solid fa-bag-shopping"></i> Add to Bag
      </button>
    </div>

    <div class="mt-auto pt-3 border-top small text-muted">
      <div><strong>SKU:</strong> <?= e($product['sku']) ?></div>
      <div><strong>Seller:</strong> <?= e($product['store_name']) ?> (<?= number_format((float)$product['seller_rating'], 1) ?> <i class="fa-solid fa-star text-warning"></i>)</div>
    </div>
  </div>
</div>

<h4 class="fw-bold mb-3">Related Products</h4>
<div class="row g-3 g-md-4">
  <?php foreach ($related as $product): ?>
    <div class="col-6 col-md-3">
      <?php require VIEW_PATH . '/components/product-card.php'; ?>
    </div>
  <?php endforeach; ?>
</div>
