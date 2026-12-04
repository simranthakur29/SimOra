<div class="dash-kpi-card" style="max-width:560px;">
  <h5 class="fw-bold mb-3">Profile Settings</h5>
  <form method="POST" action="<?= url('/customer/profile') ?>">
    <?= csrf_field() ?>
    <div class="mb-3">
      <label class="form-label small fw-semibold">Full Name</label>
      <input type="text" name="name" value="<?= e($user['name']) ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label small fw-semibold">Email</label>
      <input type="email" value="<?= e($user['email']) ?>" class="form-control" disabled>
    </div>
    <div class="mb-3">
      <label class="form-label small fw-semibold">Phone</label>
      <input type="text" name="phone" value="<?= e($user['phone'] ?? '') ?>" class="form-control">
    </div>
    <button type="submit" class="sim-btn-primary">Save Changes</button>
  </form>
</div>
