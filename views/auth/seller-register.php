<h4 class="fw-bold mb-1">Become a SimOra Seller</h4>
<p class="text-muted small mb-4">Apply to open your independent studio on SimOra.</p>
<form method="POST" action="<?= url('/seller/register') ?>" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <div class="mb-2">
    <label class="form-label small fw-semibold">Store Name</label>
    <input type="text" name="store_name" class="form-control rounded-3" required>
  </div>
  <div class="mb-2">
    <label class="form-label small fw-semibold">Owner Name</label>
    <input type="text" name="owner_name" class="form-control rounded-3" required>
  </div>
  <div class="row g-2 mb-2">
    <div class="col-6">
      <label class="form-label small fw-semibold">Email</label>
      <input type="email" name="email" class="form-control rounded-3" required>
    </div>
    <div class="col-6">
      <label class="form-label small fw-semibold">Phone</label>
      <input type="text" name="phone" class="form-control rounded-3" required>
    </div>
  </div>
  <div class="mb-2">
    <label class="form-label small fw-semibold">Business Address</label>
    <input type="text" name="business_address" class="form-control rounded-3" required>
  </div>
  <div class="mb-2">
    <label class="form-label small fw-semibold">Store Description</label>
    <textarea name="store_description" rows="2" class="form-control rounded-3"></textarea>
  </div>
  <div class="row g-2 mb-2">
    <div class="col-6">
      <label class="form-label small fw-semibold">Bank Name</label>
      <input type="text" name="bank_name" class="form-control rounded-3">
    </div>
    <div class="col-6">
      <label class="form-label small fw-semibold">Account Number</label>
      <input type="text" name="bank_account_number" class="form-control rounded-3">
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label small fw-semibold">Password (min 8 chars)</label>
    <div class="input-group">
      <input type="password" name="password" id="sellerPassword" class="form-control rounded-3" minlength="8" required>
      <button class="btn btn-outline-secondary" type="button" onclick="const i=document.getElementById('sellerPassword');i.type=i.type==='password'?'text':'password';this.querySelector('i').className=i.type==='password'?'fa-regular fa-eye':'fa-regular fa-eye-slash';"><i class="fa-regular fa-eye"></i></button>
    </div>
  </div>
  <button type="submit" class="sim-btn-primary w-100 justify-content-center mb-3">Submit Application</button>
</form>
<div class="text-center small text-muted">
  Already registered? <a href="<?= url('/login') ?>" class="fw-semibold" style="color:var(--sim-accent)">Sign In</a>
</div>
