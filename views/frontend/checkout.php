<h3 class="fw-bold mb-4">Checkout</h3>
<form method="POST" action="<?= url('/checkout/place-order') ?>">
  <?= csrf_field() ?>
  <div class="row g-4">
    <div class="col-lg-7">
      <div class="bg-white rounded-4 border p-4 mb-4">
        <h5 class="fw-bold mb-3">Shipping Details</h5>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Full Name</label>
            <input type="text" name="full_name" value="<?= e($_SESSION['user']['name'] ?? '') ?>" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Phone</label>
            <input type="text" name="phone" class="form-control" required>
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">Street Address</label>
            <input type="text" name="address_line1" class="form-control" required>
          </div>
          <div class="col-md-5">
            <label class="form-label small fw-semibold">City</label>
            <input type="text" name="city" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold">State</label>
            <input type="text" name="state" class="form-control" required>
          </div>
          <div class="col-md-3">
            <label class="form-label small fw-semibold">Postal Code</label>
            <input type="text" name="postal_code" class="form-control" required>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-4 border p-4">
        <h5 class="fw-bold mb-3">Payment Method</h5>
        <div class="form-check mb-2">
          <input class="form-check-input" type="radio" name="payment_method" value="cod" id="payCod" checked>
          <label class="form-check-label fw-semibold" for="payCod">Cash on Delivery (COD)</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="payment_method" value="mock_gateway" id="payMock">
          <label class="form-check-label fw-semibold" for="payMock">SimOra Instant Pay (Dev Gateway)</label>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="bg-white rounded-4 border p-4">
        <h5 class="fw-bold mb-3">Order Summary</h5>
        <?php foreach ($cart['items'] as $item): ?>
          <div class="d-flex justify-content-between small mb-2">
            <span><?= e($item['name']) ?> &times; <?= (int)$item['quantity'] ?></span>
            <span><?= format_price($item['unit_price'] * $item['quantity']) ?></span>
          </div>
        <?php endforeach; ?>
        <hr>
        <div class="d-flex justify-content-between mb-1"><span>Subtotal</span><span><?= format_price($cart['subtotal']) ?></span></div>
        <div class="d-flex justify-content-between mb-1"><span>Discount</span><span>-<?= format_price($cart['discount']) ?></span></div>
        <div class="d-flex justify-content-between mb-2"><span>Shipping</span><span><?= $cart['shipping'] > 0 ? format_price($cart['shipping']) : 'Free' ?></span></div>
        <div class="d-flex justify-content-between fw-bold fs-5 mb-4"><span>Total</span><span><?= format_price($cart['total']) ?></span></div>
        <button type="submit" class="sim-btn-primary w-100 justify-content-center">Place Order</button>
      </div>
    </div>
  </div>
</form>
