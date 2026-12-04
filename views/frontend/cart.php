<h3 class="fw-bold mb-4">Your Shopping Bag</h3>
<?php if (empty($cart['items'])): ?>
  <div class="bg-white rounded-4 border p-5 text-center">
    <i class="fa-solid fa-bag-shopping fa-3x text-muted mb-3"></i>
    <h5>Your bag is empty</h5>
    <p class="text-muted">Discover curated fashion &amp; lifestyle pieces on SimOra.</p>
    <a href="<?= url('/shop') ?>" class="sim-btn-primary">Continue Shopping</a>
  </div>
<?php else: ?>
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="bg-white rounded-4 border p-3 p-md-4">
        <?php foreach ($cart['items'] as $item): ?>
          <div class="d-flex align-items-center justify-content-between gap-3 py-3 border-bottom">
            <div class="d-flex align-items-center gap-3">
              <img src="<?= e($item['image'] ?: 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=200&q=80') ?>"
                   class="rounded-3" style="width:68px;height:68px;object-fit:cover;">
              <div>
                <a href="<?= url('/product/' . urlencode($item['slug'])) ?>" class="fw-bold d-block"><?= e($item['name']) ?></a>
                <span class="small text-muted">Sold by <?= e($item['store_name']) ?></span>
                <div class="fw-semibold small mt-1"><?= format_price($item['unit_price']) ?></div>
              </div>
            </div>
            <div class="d-flex align-items-center gap-2">
              <form method="POST" action="<?= url('/cart/update') ?>" class="d-flex gap-1">
                <?= csrf_field() ?>
                <input type="hidden" name="item_id" value="<?= (int)$item['id'] ?>">
                <input type="number" name="quantity" value="<?= (int)$item['quantity'] ?>" min="1" max="<?= (int)$item['stock_qty'] ?>" class="form-control form-control-sm" style="width:65px;">
                <button class="btn btn-sm btn-outline-secondary" type="submit">Update</button>
              </form>
              <form method="POST" action="<?= url('/cart/remove') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="item_id" value="<?= (int)$item['id'] ?>">
                <button class="btn btn-sm btn-outline-danger" type="submit"><i class="fa-solid fa-trash"></i></button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="bg-white rounded-4 border p-4">
        <h5 class="fw-bold mb-3">Order Summary</h5>
        <form method="POST" action="<?= url('/cart/coupon') ?>" class="d-flex gap-2 mb-3">
          <?= csrf_field() ?>
          <input type="text" name="coupon_code" value="<?= e($cart['coupon_code'] ?? '') ?>" class="form-control rounded-pill" placeholder="Coupon (e.g. SIMORA20)">
          <button class="sim-btn-outline py-1 px-3" type="submit">Apply</button>
        </form>
        <div class="d-flex justify-content-between mb-2"><span>Subtotal</span><span><?= format_price($cart['subtotal']) ?></span></div>
        <?php if ($cart['discount'] > 0): ?>
          <div class="d-flex justify-content-between mb-2 text-success"><span>Discount</span><span>-<?= format_price($cart['discount']) ?></span></div>
        <?php endif; ?>
        <div class="d-flex justify-content-between mb-2"><span>Shipping</span><span><?= $cart['shipping'] > 0 ? format_price($cart['shipping']) : 'Free' ?></span></div>
        <hr>
        <div class="d-flex justify-content-between fw-bold fs-5 mb-4"><span>Total</span><span><?= format_price($cart['total']) ?></span></div>
        <a href="<?= url('/checkout') ?>" class="sim-btn-primary w-100 justify-content-center">Proceed to Checkout</a>
      </div>
    </div>
  </div>
<?php endif; ?>
