<div class="dash-kpi-card">
  <h5 class="fw-bold mb-3">User Management</h5>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td class="fw-semibold"><?= e($u['name']) ?></td>
            <td><?= e($u['email']) ?></td>
            <td><span class="badge text-bg-light border"><?= strtoupper(e($u['role'])) ?></span></td>
            <td><span class="dash-status-pill status-<?= e($u['status']) ?>"><?= ucfirst(e($u['status'])) ?></span></td>
            <td>
              <?php if ($u['role'] !== 'admin'): ?>
                <form method="POST" action="<?= url('/admin/users/status') ?>">
                  <?= csrf_field() ?>
                  <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                  <input type="hidden" name="status" value="<?= $u['status'] === 'active' ? 'suspended' : 'active' ?>">
                  <button class="btn btn-sm btn-outline-secondary rounded-pill" type="submit">
                    <?= $u['status'] === 'active' ? 'Suspend' : 'Activate' ?>
                  </button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
