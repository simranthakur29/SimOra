<div class="row g-4">
  <div class="col-md-4">
    <div class="dash-kpi-card">
      <h6 class="fw-bold mb-3">Add Category</h6>
      <form method="POST" action="<?= url('/admin/categories/store') ?>">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label small fw-semibold">Name</label><input type="text" name="name" class="form-control" required></div>
        <div class="mb-3"><label class="form-label small fw-semibold">FontAwesome Icon</label><input type="text" name="icon" value="fa-tag" class="form-control"></div>
        <button class="sim-btn-primary w-100 justify-content-center" type="submit">Create Category</button>
      </form>
    </div>
  </div>
  <div class="col-md-8">
    <div class="dash-kpi-card">
      <h6 class="fw-bold mb-3">All Categories</h6>
      <table class="table align-middle mb-0">
        <thead><tr><th>Name</th><th>Slug</th><th>Icon</th></tr></thead>
        <tbody>
          <?php foreach ($categories as $c): ?>
            <tr><td class="fw-semibold"><?= e($c['name']) ?></td><td class="text-muted small"><?= e($c['slug']) ?></td><td><i class="fa-solid <?= e($c['icon']) ?>"></i></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
