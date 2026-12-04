<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3"><div class="dash-kpi-card"><div class="small text-muted">Net Revenue</div><div class="fs-3 fw-bold"><?= format_price($stats['revenue']) ?></div></div></div>
  <div class="col-6 col-xl-3"><div class="dash-kpi-card"><div class="small text-muted">Total Orders</div><div class="fs-3 fw-bold"><?= (int)$stats['total_orders'] ?></div></div></div>
  <div class="col-6 col-xl-3"><div class="dash-kpi-card"><div class="small text-muted">Products</div><div class="fs-3 fw-bold"><?= (int)$stats['total_products'] ?></div></div></div>
  <div class="col-6 col-xl-3"><div class="dash-kpi-card"><div class="small text-muted">Pending Orders</div><div class="fs-3 fw-bold"><?= (int)$stats['pending_orders'] ?></div></div></div>
</div>

<div class="row g-4 mb-4">
  <div class="col-lg-8">
    <div class="dash-kpi-card h-100">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Weekly Revenue</h6>
        <a href="<?= url('/seller/export-csv') ?>" class="btn btn-sm btn-outline-secondary rounded-pill"><i class="fa-solid fa-download me-1"></i> Export CSV</a>
      </div>
      <canvas id="sellerRevenueChart" height="120"></canvas>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="dash-kpi-card h-100">
      <h6 class="fw-bold mb-3">Top Products</h6>
      <?php foreach ($topProducts as $tp): ?>
        <div class="d-flex justify-content-between align-items-center py-2 border-bottom small">
          <span class="text-truncate me-2 fw-semibold"><?= e($tp['name']) ?></span>
          <span class="badge rounded-pill text-bg-light"><?= (int)$tp['sales_count'] ?> sold</span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<script>
new Chart(document.getElementById('sellerRevenueChart'), {
  type: 'bar',
  data: {
    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
    datasets: [{ label: 'Revenue ($)', data: [420, 680, 510, 890, 740, 1120, 960], backgroundColor: '#5b3e96', borderRadius: 8 }]
  },
  options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});
</script>
