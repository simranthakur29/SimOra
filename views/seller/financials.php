<div class="row g-3 mb-4">
  <div class="col-md-6"><div class="dash-kpi-card"><div class="small text-muted">Total Net Earnings</div><div class="fs-3 fw-bold"><?= format_price($totalEarned) ?></div></div></div>
  <div class="col-md-6"><div class="dash-kpi-card"><div class="small text-muted">Available for Payout</div><div class="fs-3 fw-bold text-success"><?= format_price($available) ?></div></div></div>
</div>

<div class="dash-kpi-card mb-4">
  <h6 class="fw-bold mb-3">Request Payout</h6>
  <form method="POST" action="<?= url('/seller/payouts/request') ?>" class="d-flex gap-2" style="max-width:400px;">
    <?= csrf_field() ?>
    <input type="number" step="0.01" name="amount" max="<?= (float)$available ?>" class="form-control" placeholder="Amount ($)" required>
    <button class="sim-btn-primary" type="submit">Request</button>
  </form>
</div>

<div class="dash-kpi-card">
  <h6 class="fw-bold mb-3">Payout History</h6>
  <table class="table align-middle mb-0">
    <thead><tr><th>ID</th><th>Amount</th><th>Status</th><th>Date</th></tr></thead>
    <tbody>
      <?php foreach ($payouts as $p): ?>
        <tr><td>#<?= (int)$p['id'] ?></td><td class="fw-bold"><?= format_price($p['amount']) ?></td><td><span class="dash-status-pill status-<?= e($p['status']) ?>"><?= ucfirst(e($p['status'])) ?></span></td><td class="small text-muted"><?= e($p['created_at']) ?></td></tr>
      <?php endforeach; ?>
      <?php if (empty($payouts)): ?><tr><td colspan="4" class="text-center text-muted py-3">No payout requests yet.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
