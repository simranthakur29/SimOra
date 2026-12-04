<h3 class="fw-bold mb-1">Super Admin Portal</h3>
<p class="text-muted small mb-4">Restricted access for SimOra platform administrators.</p>

<form method="POST" action="<?= url('/admin/login') ?>">
  <?= csrf_field() ?>
  <div class="mb-3">
    <label class="form-label small fw-semibold">Admin Email</label>
    <input type="email" name="email" class="form-control auth-input" placeholder="admin@simora.com" required>
  </div>
  <div class="mb-4">
    <label class="form-label small fw-semibold">Password</label>
    <div class="input-group">
      <input type="password" name="password" id="adminPassword" class="form-control auth-input" placeholder="••••••••" required>
      <button class="btn btn-outline-secondary" type="button" onclick="togglePwd('adminPassword', this)"><i class="fa-regular fa-eye"></i></button>
    </div>
  </div>
  <button type="submit" class="sim-btn-primary w-100 justify-content-center py-2 mb-3">Sign In to Admin <i class="fa-solid fa-shield-halved ms-1"></i></button>
</form>

<div class="text-center small text-muted">
  <a href="<?= url('/login') ?>" style="color:var(--sim-accent)">Back to Customer / Seller Login</a>
</div>

<script>
function togglePwd(id, btn) {
  const inp = document.getElementById(id);
  const icon = btn.querySelector('i');
  if (inp.type === 'password') {
    inp.type = 'text';
    icon.className = 'fa-regular fa-eye-slash';
  } else {
    inp.type = 'password';
    icon.className = 'fa-regular fa-eye';
  }
}
</script>
