<h4 class="fw-bold mb-1">Reset Password</h4>
<form method="POST" action="<?= url('/reset-password') ?>">
  <?= csrf_field() ?>
  <input type="hidden" name="token" value="<?= e($token ?? '') ?>">
  <div class="mb-3">
    <label class="form-label small fw-semibold">New Password (min 8 chars)</label>
    <input type="password" name="password" class="form-control rounded-3" minlength="8" required>
  </div>
  <button type="submit" class="sim-btn-primary w-100 justify-content-center">Update Password</button>
</form>
