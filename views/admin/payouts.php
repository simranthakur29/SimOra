<div class="dash-kpi-card">
  <h5 class="fw-bold mb-3">Seller Payout Requests</h5>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>Store</th><th>Amount</th><th>Status</th><th>Date</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($payouts as $p): ?>
          <tr>
            <td class="fw-semibold"><?= e($p['store_name']) ?></td>
            <td class="fw-bold"><?= format_price($p['amount']) ?></td>
            <td><span class="dash-status-pill status-<?= e($p['status']) ?>"><?= ucfirst(e($p['status'])) ?></span></td>
            <td class="small text-muted"><?= e($p['created_at']) ?></td>
            <td>
              <form method="POST" action="<?= url('/admin/payouts/status') ?>" class="d-flex gap-1">
                <?= csrf_field() ?>
                <input type="hidden" name="payout_id" value="<?= (int)$p['id'] ?>">
                <button name="status" value="paid" class="btn btn-sm btn-outline-success rounded-pill" type="submit">Mark Paid</button>
                <button name="status" value="rejected" class="btn btn-sm btn-outline-danger rounded-pill" type="submit">Reject</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($payouts)): ?><tr><td colspan="5" class="text-center text-muted py-4">No payout requests.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
