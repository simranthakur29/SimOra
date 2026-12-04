<div class="dash-kpi-card">
  <h5 class="fw-bold mb-3">Seller Orders</h5>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>Suborder #</th><th>Subtotal</th><th>Commission</th><th>Your Earning</th><th>Status</th><th>Update</th></tr></thead>
      <tbody>
        <?php foreach ($orders as $o): ?>
          <tr>
            <td class="fw-semibold"><?= e($o['suborder_number']) ?></td>
            <td><?= format_price($o['subtotal']) ?></td>
            <td class="text-danger">-<?= format_price($o['commission_amount']) ?></td>
            <td class="fw-bold text-success"><?= format_price($o['seller_earning']) ?></td>
            <td><span class="dash-status-pill status-<?= e($o['status']) ?>"><?= ucfirst(e($o['status'])) ?></span></td>
            <td>
              <form method="POST" action="<?= url('/seller/orders/status') ?>" class="d-flex gap-1">
                <?= csrf_field() ?>
                <input type="hidden" name="seller_order_id" value="<?= (int)$o['id'] ?>">
                <select name="status" class="form-select form-select-sm" style="width:130px;">
                  <?php foreach (['confirmed','processing','shipped','delivered'] as $st): ?>
                    <option value="<?= $st ?>" <?= $o['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                  <?php endforeach; ?>
                </select>
                <button class="btn btn-sm btn-outline-primary" type="submit">Save</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($orders)): ?><tr><td colspan="6" class="text-center text-muted py-4">No orders yet.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
