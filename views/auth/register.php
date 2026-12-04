<h4 class="fw-bold mb-1">Create Account</h4>
<p class="text-muted small mb-4">Join SimOra for curated fashion and seamless checkout.</p>
<form method="POST" action="<?= url('/register') ?>">
  <?= csrf_field() ?>
  <div class="mb-3">
    <label class="form-label small fw-semibold">Full Name</label>
    <input type="text" name="name" class="form-control rounded-3" required>
  </div>
  <div class="mb-3">
    <label class="form-label small fw-semibold">Email Address</label>
    <input type="email" name="email" class="form-control rounded-3" required>
  </div>
  <div class="mb-3">
    <label class="form-label small fw-semibold">Phone (Optional)</label>
    <input type="text" name="phone" class="form-control rounded-3">
  </div>
  <div class="mb-3">
    <label class="form-label small fw-semibold">Password (min 8 chars)</label>
    <div class="input-group">
      <input type="password" name="password" id="regPassword" class="form-control rounded-3" minlength="8" required>
      <button class="btn btn-outline-secondary" type="button" onclick="const i=document.getElementById('regPassword');i.type=i.type==='password'?'text':'password';this.querySelector('i').className=i.type==='password'?'fa-regular fa-eye':'fa-regular fa-eye-slash';"><i class="fa-regular fa-eye"></i></button>
    </div>
  </div>
  <div class="mb-4">
    <label class="form-label small fw-semibold">Confirm Password</label>
    <input type="password" name="password_confirmation" class="form-control rounded-3" minlength="8" required>
  </div>
  <button type="submit" class="sim-btn-primary w-100 justify-content-center mb-3">Create Account</button>
</form>
<div class="text-center small text-muted">
  Already have an account? <a href="<?= url('/login') ?>" class="fw-semibold" style="color:var(--sim-accent)">Sign In</a>
</div>
