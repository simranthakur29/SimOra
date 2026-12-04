<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3"><div class="dash-kpi-card"><div class="small text-muted">Platform Revenue</div><div class="fs-3 fw-bold"><?= format_price($stats['revenue']) ?></div></div></div>
  <div class="col-6 col-xl-3"><div class="dash-kpi-card"><div class="small text-muted">Commission Earned</div><div class="fs-3 fw-bold text-success"><?= format_price($stats['commission']) ?></div></div></div>
  <div class="col-6 col-xl-3"><div class="dash-kpi-card"><div class="small text-muted">Active Sellers</div><div class="fs-3 fw-bold"><?= (int)$stats['sellers'] ?> <span class="small text-warning">(<?= (int)$stats['pending_sellers'] ?> pending)</span></div></div></div>
  <div class="col-6 col-xl-3"><div class="dash-kpi-card"><div class="small text-muted">Total Orders</div><div class="fs-3 fw-bold"><?= (int)$stats['orders'] ?></div></div></div>
</div>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="dash-kpi-card h-100">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Platform Sales</h6>
        <a href="<?= url('/admin/export-csv') ?>" class="btn btn-sm btn-outline-secondary rounded-pill"><i class="fa-solid fa-download me-1"></i> Export CSV</a>
      </div>
      <canvas id="adminSalesChart" height="130"></canvas>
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

<script>
new Chart(document.getElementById('adminSalesChart'), {
  type: 'bar',
  data: {
    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
    datasets: [{ label: 'Revenue ($)', data: [4200, 5800, 5100, 7900, 8400, 10200], backgroundColor: '#5b3e96', borderRadius: 8 }]
  },
  options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});
</script>
