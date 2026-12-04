<div class="row g-4">
  <div class="col-lg-5">
    <div class="dash-kpi-card">
      <h5 class="fw-bold mb-3">Add New Address</h5>
      <form method="POST" action="<?= url('/customer/addresses/store') ?>">
        <?= csrf_field() ?>
        <div class="mb-2"><label class="form-label small fw-semibold">Label (e.g. Home, Office)</label><input type="text" name="label" value="Home" class="form-control" required></div>
        <div class="mb-2"><label class="form-label small fw-semibold">Full Name</label><input type="text" name="full_name" class="form-control" required></div>
        <div class="mb-2"><label class="form-label small fw-semibold">Phone</label><input type="text" name="phone" class="form-control" required></div>
        <div class="mb-2"><label class="form-label small fw-semibold">Street Address</label><input type="text" name="address_line1" class="form-control" required></div>
        <div class="row g-2 mb-3">
          <div class="col-5"><label class="form-label small fw-semibold">City</label><input type="text" name="city" class="form-control" required></div>
          <div class="col-4"><label class="form-label small fw-semibold">State</label><input type="text" name="state" class="form-control" required></div>
          <div class="col-3"><label class="form-label small fw-semibold">ZIP</label><input type="text" name="postal_code" class="form-control" required></div>
        </div>
        <button type="submit" class="sim-btn-primary w-100 justify-content-center">Save Address</button>
      </form>
    </div>
  </div>
  <div class="col-lg-7">
    <div class="row g-3">
      <?php foreach ($addresses as $addr): ?>
        <div class="col-md-6">
          <div class="dash-kpi-card h-100 d-flex flex-column justify-content-between">
            <div>
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge rounded-pill text-bg-light border"><?= e($addr['label']) ?></span>
                <form method="POST" action="<?= url('/customer/addresses/delete') ?>">
                  <?= csrf_field() ?>
                  <input type="hidden" name="address_id" value="<?= (int)$addr['id'] ?>">
                  <button class="btn btn-sm text-danger p-0" type="submit" title="Delete"><i class="fa-solid fa-trash"></i></button>
                </form>
              </div>
              <div class="fw-bold"><?= e($addr['full_name']) ?></div>
              <div class="small text-muted"><?= e($addr['address_line1']) ?>, <?= e($addr['city']) ?>, <?= e($addr['state']) ?> <?= e($addr['postal_code']) ?></div>
              <div class="small text-muted mt-1"><i class="fa-solid fa-phone me-1"></i><?= e($addr['phone']) ?></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
      <?php if (empty($addresses)): ?>
        <div class="col-12"><div class="dash-kpi-card text-center py-5 text-muted">No saved addresses yet.</div></div>
      <?php endif; ?>
    </div>
  </div>
</div>
