<div class="dash-kpi-card">
  <h5 class="fw-bold mb-3">My Orders</h5>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>Order #</th><th>Subtotal</th><th>Total</th><th>Status</th><th>Date</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($orders as $o): ?>
          <tr>
            <td class="fw-semibold"><?= e($o['order_number']) ?></td>
            <td><?= format_price($o['subtotal']) ?></td>
            <td class="fw-bold"><?= format_price($o['total_amount']) ?></td>
            <td><span class="dash-status-pill status-<?= e($o['order_status']) ?>"><?= ucfirst(e($o['order_status'])) ?></span></td>
            <td class="small text-muted"><?= e($o['created_at']) ?></td>
            <td>
              <?php if (in_array($o['order_status'], ['pending', 'confirmed'], true)): ?>
                <form method="POST" action="<?= url('/customer/orders/cancel') ?>">
                  <?= csrf_field() ?>
                  <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                  <button class="btn btn-sm btn-outline-danger rounded-pill" type="submit">Cancel</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($orders)): ?><tr><td colspan="6" class="text-center text-muted py-4">No orders found.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
