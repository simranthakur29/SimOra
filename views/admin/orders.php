<div class="dash-kpi-card">
  <h5 class="fw-bold mb-3">All Platform Orders</h5>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>Order #</th><th>Customer</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th></tr></thead>
      <tbody>
        <?php foreach ($orders as $o): ?>
          <tr>
            <td class="fw-semibold"><?= e($o['order_number']) ?></td>
            <td><?= e($o['customer_name']) ?></td>
            <td class="fw-bold"><?= format_price($o['total_amount']) ?></td>
            <td><?= strtoupper(e($o['payment_method'])) ?></td>
            <td><span class="dash-status-pill status-<?= e($o['order_status']) ?>"><?= ucfirst(e($o['order_status'])) ?></span></td>
            <td class="small text-muted"><?= e($o['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($orders)): ?><tr><td colspan="6" class="text-center text-muted py-4">No orders yet.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
