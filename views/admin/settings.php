<div class="dash-kpi-card" style="max-width:640px;">
  <h5 class="fw-bold mb-3">Platform Settings</h5>
  <form method="POST" action="<?= url('/admin/settings') ?>">
    <?= csrf_field() ?>
    <div class="mb-3"><label class="form-label small fw-semibold">Site Name</label><input type="text" name="site_name" value="<?= e($settings['site_name'] ?? 'SimOra') ?>" class="form-control"></div>
    <div class="mb-3"><label class="form-label small fw-semibold">Support Email</label><input type="email" name="support_email" value="<?= e($settings['support_email'] ?? 'support@simora.com') ?>" class="form-control"></div>
    <div class="row g-3 mb-3">
      <div class="col-6"><label class="form-label small fw-semibold">Global Commission (%)</label><input type="number" step="0.01" name="global_commission_rate" value="<?= e($settings['global_commission_rate'] ?? '10.00') ?>" class="form-control"></div>
      <div class="col-6"><label class="form-label small fw-semibold">Free Shipping Threshold ($)</label><input type="number" step="0.01" name="free_shipping_threshold" value="<?= e($settings['free_shipping_threshold'] ?? '99.00') ?>" class="form-control"></div>
    </div>
    <button type="submit" class="sim-btn-primary">Save Settings</button>
  </form>
</div>
