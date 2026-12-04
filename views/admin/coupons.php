<div class="row g-4">
  <div class="col-md-4">
    <div class="dash-kpi-card">
      <h6 class="fw-bold mb-3">Create Coupon</h6>
      <form method="POST" action="<?= url('/admin/coupons/store') ?>">
        <?= csrf_field() ?>
        <div class="mb-2"><label class="form-label small fw-semibold">Code</label><input type="text" name="code" class="form-control" required></div>
        <div class="mb-2"><label class="form-label small fw-semibold">Type</label><select name="discount_type" class="form-select"><option value="percentage">Percentage (%)</option><option value="fixed">Fixed ($)</option></select></div>
        <div class="mb-2"><label class="form-label small fw-semibold">Value</label><input type="number" step="0.01" name="discount_value" class="form-control" required></div>
        <div class="mb-3"><label class="form-label small fw-semibold">Min Order ($)</label><input type="number" step="0.01" name="min_order_value" value="0" class="form-control"></div>
        <button class="sim-btn-primary w-100 justify-content-center" type="submit">Create Coupon</button>
      </form>
    </div>
  </div>
  <div class="col-md-8">
    <div class="dash-kpi-card">
      <h6 class="fw-bold mb-3">Active Coupons</h6>
      <table class="table align-middle mb-0">
        <thead><tr><th>Code</th><th>Type</th><th>Value</th><th>Min Order</th></tr></thead>
        <tbody>
          <?php foreach ($coupons as $c): ?>
            <tr><td class="fw-bold"><?= e($c['code']) ?></td><td><?= ucfirst(e($c['discount_type'])) ?></td><td><?= e($c['discount_value']) ?></td><td><?= format_price($c['min_order_value']) ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
