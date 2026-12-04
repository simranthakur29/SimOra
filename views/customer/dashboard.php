<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="dash-kpi-card d-flex align-items-center justify-content-between">
      <div>
        <div class="small text-muted mb-1">Total Orders</div>
        <div class="fs-3 fw-bold"><?= (int)$stats['total_orders'] ?></div>
      </div>
      <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#f3eef9;color:#5b3e96;">
        <i class="fa-solid fa-box fa-lg"></i>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="dash-kpi-card d-flex align-items-center justify-content-between">
      <div>
        <div class="small text-muted mb-1">Active Orders</div>
        <div class="fs-3 fw-bold"><?= (int)$stats['pending_orders'] ?></div>
      </div>
      <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#fef3c7;color:#92400e;">
        <i class="fa-solid fa-truck-fast fa-lg"></i>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="dash-kpi-card d-flex align-items-center justify-content-between">
      <div>
        <div class="small text-muted mb-1">Total Spent</div>
        <div class="fs-3 fw-bold"><?= format_price($stats['total_spent']) ?></div>
      </div>
      <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#dcfce7;color:#166534;">
        <i class="fa-solid fa-wallet fa-lg"></i>
      </div>
    </div>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-4"><a href="<?= url('/shop') ?>" class="dash-kpi-card d-flex align-items-center gap-3 text-decoration-none"><i class="fa-solid fa-bag-shopping fs-4" style="color:var(--sim-accent)"></i><div><div class="fw-bold">Continue Shopping</div><div class="small text-muted">Explore new arrivals</div></div></a></div>
  <div class="col-md-4"><a href="<?= url('/customer/wishlist') ?>" class="dash-kpi-card d-flex align-items-center gap-3 text-decoration-none"><i class="fa-solid fa-heart fs-4 text-danger"></i><div><div class="fw-bold">Saved Wishlist</div><div class="small text-muted">View favorite pieces</div></div></a></div>
  <div class="col-md-4"><a href="<?= url('/customer/addresses') ?>" class="dash-kpi-card d-flex align-items-center gap-3 text-decoration-none"><i class="fa-solid fa-location-dot fs-4 text-primary"></i><div><div class="fw-bold">Address Book</div><div class="small text-muted">Manage shipping addresses</div></div></a></div>
</div>

<div class="dash-kpi-card">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-bold mb-0">Recent Orders</h6>
    <a href="<?= url('/customer/orders') ?>" class="small fw-semibold" style="color:var(--sim-accent)">View All</a>
  </div>
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead><tr><th>Order #</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th></tr></thead>
      <tbody>
        <?php foreach ($recentOrders as $o): ?>
          <tr>
            <td class="fw-semibold"><?= e($o['order_number']) ?></td>
            <td class="fw-bold"><?= format_price($o['total_amount']) ?></td>
            <td><?= strtoupper(e($o['payment_method'])) ?></td>
            <td><span class="dash-status-pill status-<?= e($o['order_status']) ?>"><?= ucfirst(e($o['order_status'])) ?></span></td>
            <td class="small text-muted"><?= e($o['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($recentOrders)): ?><tr><td colspan="5" class="text-center text-muted py-4">No orders yet. <a href="<?= url('/shop') ?>" style="color:var(--sim-accent)">Start shopping!</a></td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
