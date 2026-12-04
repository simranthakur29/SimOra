<div class="dash-kpi-card text-center py-5">
  <i class="fa-solid fa-hourglass-half fa-3x mb-3" style="color:var(--sim-accent)"></i>
  <h4>Store Pending Approval</h4>
  <p class="text-muted">Your studio <strong><?= e($seller['store_name'] ?? 'Store') ?></strong> is currently under review by the SimOra Super Admin team.</p>
  <a href="<?= url('/') ?>" class="sim-btn-outline">Return to Storefront</a>
</div>
