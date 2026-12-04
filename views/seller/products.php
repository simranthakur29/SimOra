<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="fw-bold mb-0">My Products</h5>
  <button class="sim-btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal"><i class="fa-solid fa-plus"></i> Add Product</button>
</div>

<div class="dash-kpi-card">
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($products as $p): ?>
          <tr>
            <td class="fw-semibold"><?= e($p['name']) ?></td>
            <td><?= e($p['category_name']) ?></td>
            <td><?= format_price($p['sale_price'] ?: $p['regular_price']) ?></td>
            <td><?= (int)$p['stock_qty'] ?></td>
            <td><span class="dash-status-pill status-<?= e($p['status']) ?>"><?= ucfirst(e($p['status'])) ?></span></td>
            <td>
              <form method="POST" action="<?= url('/seller/products/delete') ?>" onsubmit="return confirm('Delete this product?')">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                <button class="btn btn-sm btn-outline-danger rounded-pill" type="submit">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="addProductModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form method="POST" action="<?= url('/seller/products/store') ?>" enctype="multipart/form-data" class="modal-content rounded-4">
      <?= csrf_field() ?>
      <div class="modal-header"><h5 class="modal-title fw-bold">Add New Product</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body row g-3">
        <div class="col-md-8"><label class="form-label small fw-semibold">Product Name</label><input type="text" name="name" class="form-control" required></div>
        <div class="col-md-4"><label class="form-label small fw-semibold">Category</label>
          <select name="category_id" class="form-select" required>
            <?php foreach ($categories as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4"><label class="form-label small fw-semibold">Regular Price</label><input type="number" step="0.01" name="regular_price" class="form-control" required></div>
        <div class="col-md-4"><label class="form-label small fw-semibold">Sale Price (Optional)</label><input type="number" step="0.01" name="sale_price" class="form-control"></div>
        <div class="col-md-4"><label class="form-label small fw-semibold">Stock Qty</label><input type="number" name="stock_qty" value="10" class="form-control" required></div>
        <div class="col-12"><label class="form-label small fw-semibold">Short Description</label><input type="text" name="short_description" class="form-control"></div>
        <div class="col-12"><label class="form-label small fw-semibold">Full Description</label><textarea name="description" rows="3" class="form-control"></textarea></div>
        <div class="col-12"><label class="form-label small fw-semibold">Product Image</label><input type="file" name="image" class="form-control" accept="image/*"></div>
      </div>
      <div class="modal-footer"><button type="submit" class="sim-btn-primary">Publish Product</button></div>
    </form>
  </div>
</div>
