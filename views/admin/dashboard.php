<div class="row g-3 mb-4">
  <div class="col-6 col-xl-2"><div class="dash-kpi-card h-100"><div class="small text-muted">Platform Revenue</div><div class="fs-4 fw-bold"><?= format_price($stats['revenue']) ?></div></div></div>
  <div class="col-6 col-xl-2"><div class="dash-kpi-card h-100"><div class="small text-muted">Commission Earned</div><div class="fs-4 fw-bold text-success"><?= format_price($stats['commission']) ?></div></div></div>
  <div class="col-6 col-xl-2"><div class="dash-kpi-card h-100"><div class="small text-muted">Active Sellers</div><div class="fs-4 fw-bold"><?= (int)$stats['sellers'] ?></div><div class="small text-warning"><?= (int)$stats['pending_sellers'] ?> pending</div></div></div>
  <div class="col-6 col-xl-2"><div class="dash-kpi-card h-100"><div class="small text-muted">Total Orders</div><div class="fs-4 fw-bold"><?= (int)$stats['orders'] ?></div></div></div>
  <div class="col-6 col-xl-2"><div class="dash-kpi-card h-100"><div class="small text-muted">Products</div><div class="fs-4 fw-bold"><?= (int)$stats['products'] ?></div></div></div>
  <div class="col-6 col-xl-2"><div class="dash-kpi-card h-100"><div class="small text-muted">Customers</div><div class="fs-4 fw-bold"><?= (int)$stats['customers'] ?></div></div></div>
</div>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="dash-kpi-card h-100">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Platform Sales</h6>
        <a href="<?= url('/admin/export-csv') ?>" class="btn btn-sm btn-outline-secondary rounded-pill"><i class="fa-solid fa-download me-1"></i> Export CSV</a>
      </div>
      <canvas id="adminSalesChart" height="130" role="img" aria-label="Monthly platform revenue and order count"></canvas>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="dash-kpi-card h-100">
      <h6 class="fw-bold mb-3">Pending Seller Approvals</h6>
      <?php foreach ($pendingSellers as $ps): ?>
        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
          <div>
            <div class="fw-semibold small"><?= e($ps['store_name']) ?></div>
            <div class="text-muted" style="font-size:0.75rem"><?= e($ps['owner_name']) ?> &bull; <?= e($ps['business_email']) ?></div>
          </div>
          <a href="<?= url('/admin/sellers') ?>" class="btn btn-sm btn-outline-primary rounded-pill">Review</a>
        </div>
      <?php endforeach; ?>
      <?php if (empty($pendingSellers)): ?><p class="text-muted small mb-0">No pending seller applications.</p><?php endif; ?>
    </div>
  </div>
</div>

<div class="dash-kpi-card mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-bold mb-0">Recent Orders</h6>
    <a href="<?= url('/admin/orders') ?>" class="btn btn-sm btn-outline-secondary rounded-pill">View all</a>
  </div>
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
      <tbody>
        <?php foreach ($recentOrders as $order): ?>
          <tr>
            <td class="fw-semibold"><?= e($order['order_number']) ?></td>
            <td><?= e($order['customer_name']) ?></td>
            <td><?= format_price($order['total_amount']) ?></td>
            <td><span class="dash-status-pill status-<?= e($order['order_status']) ?>"><?= ucfirst(e($order['order_status'])) ?></span></td>
            <td class="small text-muted"><?= e($order['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($recentOrders)): ?><tr><td colspan="5" class="text-center text-muted py-4">No orders yet.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
const adminSalesCanvas = document.getElementById('adminSalesChart');
if (adminSalesCanvas) {
  const monthlyData = <?= json_encode(array_values($chartData), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
  new Chart(adminSalesCanvas, {
    type: 'bar',
    data: {
      labels: monthlyData.map((month) => month.label),
      datasets: [
        { label: 'Revenue (₹)', data: monthlyData.map((month) => month.revenue), backgroundColor: '#5b3e96', borderRadius: 8, yAxisID: 'revenue' },
        { label: 'Orders', data: monthlyData.map((month) => month.orders), type: 'line', borderColor: '#e49b67', backgroundColor: '#e49b67', tension: 0.3, yAxisID: 'orders' }
      ]
    },
    options: {
      responsive: true,
      interaction: { mode: 'index', intersect: false },
      scales: {
        revenue: {
          beginAtZero: true,
          position: 'left',
          title: { display: true, text: 'Revenue (₹)' },
          ticks: { callback: (value) => '₹' + Number(value).toLocaleString('en-IN') }
        },
        orders: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false }, title: { display: true, text: 'Orders' }, ticks: { precision: 0 } }
      }
    }
  });
}
</script>
