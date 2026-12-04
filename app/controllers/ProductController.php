<?php
declare(strict_types=1);

class ProductController
{
    public function index(): void
    {
        $filters = [
            'category_slug' => $_GET['category'] ?? '',
            'q'             => trim($_GET['q'] ?? ''),
            'min_price'     => $_GET['min_price'] ?? '',
            'max_price'     => $_GET['max_price'] ?? '',
            'sort'          => $_GET['sort'] ?? 'featured',
            'in_stock'      => !empty($_GET['in_stock']),
        ];
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = in_array((int)($_GET['limit'] ?? 24), [12, 24, 36, 48], true) ? (int)$_GET['limit'] : 24;
        $result = Product::list($filters, $page, $limit);
        $categories = Category::allActive();

        view('frontend/shop', [
            'pageTitle'  => 'Shop All — SimOra',
            'products'   => $result['items'],
            'pagination' => $result,
            'filters'    => $filters,
            'categories' => $categories,
        ]);
    }

    public function show(string $slug): void
    {
        $product = Product::findBySlug($slug);
        if (!$product) {
            http_response_code(404);
            view('frontend/404', ['pageTitle' => 'Product Not Found — SimOra']);
            return;
        }

        $related = Product::list(['category_slug' => $product['category_slug']], 1, 4)['items'];
        view('frontend/product-detail', [
            'pageTitle' => $product['name'] . ' — SimOra',
            'product'   => $product,
            'related'   => $related,
        ]);
    }
}
