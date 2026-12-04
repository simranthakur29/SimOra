<h4 class="fw-bold mb-1">Forgot Password</h4>
<p class="text-muted small mb-4">Enter your email to generate a password reset token.</p>
<form method="POST" action="<?= url('/forgot-password') ?>">
  <?= csrf_field() ?>
  <div class="mb-3">
    <label class="form-label small fw-semibold">Email Address</label>
    <input type="email" name="email" class="form-control rounded-3" required>
  </div>
  <button type="submit" class="sim-btn-primary w-100 justify-content-center mb-3">Send Reset Link</button>
</form>
<div class="text-center small"><a href="<?= url('/login') ?>" style="color:var(--sim-accent)">Back to Sign In</a></div>
