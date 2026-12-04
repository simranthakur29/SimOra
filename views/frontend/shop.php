<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
  <div>
    <h3 class="fw-bold mb-1">Shop SimOra</h3>
    <p class="text-muted small mb-0"><?= (int)$pagination['total'] ?> products found</p>
  </div>
  <form method="GET" action="<?= url('/shop') ?>" class="d-flex flex-wrap gap-2 align-items-center">
    <?php if (!empty($filters['category_slug'])): ?>
      <input type="hidden" name="category" value="<?= e($filters['category_slug']) ?>">
    <?php endif; ?>
    <?php if (!empty($filters['q'])): ?>
      <input type="hidden" name="q" value="<?= e($filters['q']) ?>">
    <?php endif; ?>
    <input type="number" name="min_price" value="<?= e($filters['min_price']) ?>" class="form-control form-control-sm rounded-pill" style="width:100px" placeholder="Min $">
    <input type="number" name="max_price" value="<?= e($filters['max_price']) ?>" class="form-control form-control-sm rounded-pill" style="width:100px" placeholder="Max $">
    <select name="sort" class="form-select form-select-sm rounded-pill" style="width:160px" onchange="this.form.submit()">
      <option value="featured" <?= $filters['sort'] === 'featured' ? 'selected' : '' ?>>Sort: Featured</option>
      <option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>Newest</option>
      <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
      <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
      <option value="bestselling" <?= $filters['sort'] === 'bestselling' ? 'selected' : '' ?>>Best Selling</option>
    </select>
    <button class="sim-btn-primary py-1 px-3" type="submit">Filter</button>
  </form>
</div>

<?php if (empty($products)): ?>
  <div class="text-center py-5 bg-white rounded-4 border">
    <i class="fa-solid fa-box-open fa-2x text-muted mb-3"></i>
    <h5>No products matched your filters</h5>
    <a href="<?= url('/shop') ?>" class="sim-btn-outline mt-2">Reset Filters</a>
  </div>
<?php else: ?>
  <div class="row g-3 g-md-4">
    <?php foreach ($products as $product): ?>
      <div class="col-6 col-md-4 col-xl-3">
        <?php require VIEW_PATH . '/components/product-card.php'; ?>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if ($pagination['total_pages'] > 1): ?>
    <nav class="mt-4 d-flex justify-content-center">
      <ul class="pagination">
        <?php for ($p = 1; $p <= $pagination['total_pages']; $p++): ?>
          <li class="page-item <?= $p === $pagination['page'] ? 'active' : '' ?>">
            <a class="page-link" href="<?= url('/shop?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>"><?= $p ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>
  <?php endif; ?>
<?php endif; ?>
