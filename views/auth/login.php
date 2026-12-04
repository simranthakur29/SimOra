<h3 class="fw-bold mb-1">Welcome back</h3>
<p class="text-muted small mb-4">Sign in to your SimOra account, orders, or studio.</p>

<form method="POST" action="<?= url('/login') ?>" id="loginForm">
  <?= csrf_field() ?>
  <div class="mb-3">
    <label class="form-label small fw-semibold">Email Address</label>
    <input type="email" name="email" id="loginEmail" class="form-control auth-input" placeholder="you@example.com" required>
  </div>
  <div class="mb-3">
    <div class="d-flex justify-content-between align-items-center mb-1">
      <label class="form-label small fw-semibold mb-0">Password</label>
      <a href="<?= url('/forgot-password') ?>" class="small" style="color:var(--sim-accent)">Forgot password?</a>
    </div>
    <div class="input-group">
      <input type="password" name="password" id="loginPassword" class="form-control auth-input" placeholder="••••••••" required>
      <button class="btn btn-outline-secondary" type="button" onclick="const i=document.getElementById('loginPassword');i.type=i.type==='password'?'text':'password';this.querySelector('i').className=i.type==='password'?'fa-regular fa-eye':'fa-regular fa-eye-slash';"><i class="fa-regular fa-eye"></i></button>
    </div>
  </div>
  <button type="submit" class="sim-btn-primary w-100 justify-content-center py-2 mb-3">Sign In <i class="fa-solid fa-arrow-right ms-1"></i></button>
</form>

<div class="p-3 rounded-3 mb-3" style="background:#f6f3fb;border:1px dashed #d6c5f5;">
  <div class="small fw-semibold mb-2 text-muted">Quick Demo Fill (Password: <code>Password@123</code>)</div>
  <div class="d-flex flex-wrap gap-1">
    <button type="button" class="btn btn-sm btn-light border rounded-pill" onclick="fillDemo('customer@simora.com')">Customer</button>
    <button type="button" class="btn btn-sm btn-light border rounded-pill" onclick="fillDemo('elena@simora.com')">Seller</button>
    <button type="button" class="btn btn-sm btn-light border rounded-pill" onclick="fillDemo('admin@simora.com')">Admin</button>
  </div>
</div>

<div class="text-center small text-muted">
  New to SimOra? <a href="<?= url('/register') ?>" class="fw-semibold" style="color:var(--sim-accent)">Create Account</a>
  <br>
  Want to sell? <a href="<?= url('/seller/register') ?>" class="fw-semibold" style="color:var(--sim-accent)">Open a Studio</a>
</div>

<script>
function fillDemo(email) {
  document.getElementById('loginEmail').value = email;
  document.getElementById('loginPassword').value = 'Password@123';
}
</script>
