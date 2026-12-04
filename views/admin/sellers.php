<div class="dash-kpi-card">
  <h5 class="fw-bold mb-3">Seller Management</h5>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>Store</th><th>Owner</th><th>Email</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($sellers as $s): ?>
          <tr>
            <td class="fw-semibold"><?= e($s['store_name']) ?></td>
            <td><?= e($s['owner_name']) ?></td>
            <td><?= e($s['email']) ?></td>
            <td><span class="dash-status-pill status-<?= e($s['approval_status']) ?>"><?= ucfirst(e($s['approval_status'])) ?></span></td>
            <td>
              <form method="POST" action="<?= url('/admin/sellers/status') ?>" class="d-flex gap-1">
                <?= csrf_field() ?>
                <input type="hidden" name="seller_id" value="<?= (int)$s['id'] ?>">
                <button name="approval_status" value="approved" class="btn btn-sm btn-outline-success rounded-pill" type="submit">Approve</button>
                <button name="approval_status" value="suspended" class="btn btn-sm btn-outline-danger rounded-pill" type="submit">Suspend</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
