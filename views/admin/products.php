<div class="dash-kpi-card mb-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <div>
      <h5 class="fw-bold mb-1">Product catalog</h5>
      <p class="small text-muted mb-0"><?= (int)$total ?> products across the marketplace</p>
    </div>
    <a href="<?= url('/shop') ?>" class="btn btn-sm btn-outline-secondary rounded-pill">
      <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View storefront
    </a>
  </div>

  <form method="GET" action="<?= url('/admin/products') ?>" class="row g-2 align-items-end mb-4">
    <div class="col-md-7">
      <label class="form-label small fw-semibold" for="productSearch">Search catalog</label>
      <input id="productSearch" type="search" name="q" value="<?= e($query) ?>" class="form-control" placeholder="Product, SKU, or seller">
    </div>
    <div class="col-md-3">
      <label class="form-label small fw-semibold" for="productStatus">Status</label>
      <select id="productStatus" name="status" class="form-select">
        <option value="">All statuses</option>
        <?php foreach (['active', 'draft', 'pending', 'rejected', 'out_of_stock'] as $option): ?>
          <option value="<?= e($option) ?>" <?= $status === $option ? 'selected' : '' ?>><?= e(ucwords(str_replace('_', ' ', $option))) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2 d-flex gap-2">
      <button class="btn btn-primary flex-grow-1" type="submit">Filter</button>
      <a class="btn btn-outline-secondary" href="<?= url('/admin/products') ?>" aria-label="Clear filters" title="Clear filters"><i class="fa-solid fa-xmark"></i></a>
    </div>
  </form>

  <p class="small text-muted d-lg-none mb-2">Swipe the table horizontally to reach stock and product actions.</p>
  <div class="table-responsive">
    <table class="table align-middle sim-admin-product-table">
      <thead><tr><th>Product</th><th>Seller</th><th>Price</th><th>Stock</th><th>Status</th><th>Featured</th></tr></thead>
      <tbody>
        <?php foreach ($products as $product): ?>
          <tr>
            <td>
              <div class="d-flex align-items-center gap-2">
                <?php if (!empty($product['primary_image'])): ?>
                  <img src="<?= e($product['primary_image']) ?>" alt="" width="44" height="52" class="rounded object-fit-cover">
                <?php else: ?>
                  <div class="rounded bg-light d-flex align-items-center justify-content-center text-muted" style="width:44px;height:52px"><i class="fa-regular fa-image"></i></div>
                <?php endif; ?>
                <div>
                  <div class="fw-semibold"><?= e($product['name']) ?></div>
                  <div class="small text-muted"><?= e($product['sku']) ?> · <?= e($product['category_name']) ?></div>
                </div>
              </div>
            </td>
            <td><?= e($product['store_name']) ?></td>
            <td class="text-nowrap">
              <?= format_price($product['sale_price'] ?? $product['regular_price']) ?>
              <?php if ($product['sale_price'] !== null && (float)$product['sale_price'] < (float)$product['regular_price']): ?>
                <div class="small text-muted text-decoration-line-through"><?= format_price($product['regular_price']) ?></div>
              <?php endif; ?>
            </td>
            <td>
              <span class="<?= (int)$product['stock_qty'] <= 5 ? 'text-danger fw-semibold' : '' ?>"><?= (int)$product['stock_qty'] ?></span>
              <?php if ((int)$product['stock_qty'] <= 5): ?><div class="small text-danger">Low stock</div><?php endif; ?>
            </td>
            <td>
              <form method="POST" action="<?= url('/admin/products/update') ?>" class="d-flex gap-1">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                <input type="hidden" name="action" value="status">
                <input type="hidden" name="filter_q" value="<?= e($query) ?>">
                <input type="hidden" name="filter_status" value="<?= e($status) ?>">
                <input type="hidden" name="filter_page" value="<?= (int)$page ?>">
                <select name="status" class="form-select form-select-sm" aria-label="Product status">
                  <?php foreach (['active', 'draft', 'pending', 'rejected', 'out_of_stock'] as $option): ?>
                    <option value="<?= e($option) ?>" <?= $product['status'] === $option ? 'selected' : '' ?>><?= e(ucwords(str_replace('_', ' ', $option))) ?></option>
                  <?php endforeach; ?>
                </select>
                <button class="btn btn-sm btn-outline-primary" type="submit" aria-label="Save product status" title="Save status"><i class="fa-solid fa-check"></i></button>
              </form>
            </td>
            <td>
              <form method="POST" action="<?= url('/admin/products/update') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                <input type="hidden" name="action" value="featured">
                <input type="hidden" name="is_featured" value="<?= (int)!$product['is_featured'] ?>">
                <input type="hidden" name="filter_q" value="<?= e($query) ?>">
                <input type="hidden" name="filter_status" value="<?= e($status) ?>">
                <input type="hidden" name="filter_page" value="<?= (int)$page ?>">
                <button class="btn btn-sm <?= $product['is_featured'] ? 'btn-warning' : 'btn-outline-secondary' ?> rounded-pill" type="submit">
                  <i class="fa-<?= $product['is_featured'] ? 'solid' : 'regular' ?> fa-star me-1"></i><?= $product['is_featured'] ? 'Featured' : 'Feature' ?>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($products)): ?><tr><td colspan="6" class="text-center text-muted py-5">No products match these filters.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if ($totalPages > 1): ?>
    <nav aria-label="Product pages" class="mt-3">
      <?php $firstPage = max(1, $page - 2); $lastPage = min($totalPages, $page + 2); ?>
      <ul class="pagination pagination-sm justify-content-end align-items-center mb-0">
        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
          <a class="page-link" href="<?= url('/admin/products') ?>?<?= http_build_query(['q' => $query, 'status' => $status, 'page' => max(1, $page - 1)]) ?>" aria-label="Previous page">&laquo;</a>
        </li>
        <?php for ($pageNumber = $firstPage; $pageNumber <= $lastPage; $pageNumber++): ?>
          <li class="page-item <?= $pageNumber === $page ? 'active' : '' ?>">
            <a class="page-link" href="<?= url('/admin/products') ?>?<?= http_build_query(['q' => $query, 'status' => $status, 'page' => $pageNumber]) ?>"><?= $pageNumber ?></a>
          </li>
        <?php endfor; ?>
        <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
          <a class="page-link" href="<?= url('/admin/products') ?>?<?= http_build_query(['q' => $query, 'status' => $status, 'page' => min($totalPages, $page + 1)]) ?>" aria-label="Next page">&raquo;</a>
        </li>
      </ul>
    </nav>
  <?php endif; ?>
</div>
