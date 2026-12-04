<?php
declare(strict_types=1);

class FakeStoreImporter implements ImporterInterface
{
    public function getSourceName(): string { return 'fakestore'; }

    public function import(): array
    {
        $pdo = Database::getConnection();
        $sellerId = (int)($pdo->query('SELECT id FROM seller_profiles WHERE approval_status = "approved" LIMIT 1')->fetchColumn() ?: 1);
        $catMap = $pdo->query('SELECT slug, id FROM categories')->fetchAll(PDO::FETCH_KEY_PAIR);

        $stats = ['fetched' => 0, 'inserted' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => []];
        $res = ProductImportService::fetchJsonWithRetry('https://fakestoreapi.com/products');
        if (!$res) {
            $stats['errors'][] = 'FakeStoreAPI unreachable.';
            return $stats;
        }

        foreach ($res as $p) {
            $stats['fetched']++;
            $cid = $catMap['accessories'] ?? 1;
            $priceInr = round((float)($p['price'] ?? 15) * 84, 2);

            $resStatus = ProductImportService::upsertProduct($pdo, [
                'seller_id'           => $sellerId,
                'category_id'         => $cid,
                'name'                => $p['title'] ?? 'FakeStore Item',
                'slug'                => slugify($p['title'] ?? 'item') . '-fs-' . $p['id'],
                'sku'                 => 'FS-' . $p['id'],
                'brand'               => 'FakeStore Catalog',
                'short_description'   => substr($p['description'] ?? '', 0, 280),
                'description'         => $p['description'] ?? '',
                'regular_price'       => $priceInr,
                'sale_price'          => round($priceInr * 0.85, 2),
                'stock_qty'           => rand(10, 50),
                'rating_avg'          => (float)($p['rating']['rate'] ?? 4.3),
                'rating_count'        => (int)($p['rating']['count'] ?? 20),
                'source_type'         => 'api',
                'source_name'         => 'fakestore',
                'external_product_id' => (string)$p['id'],
                'images'              => [$p['image'] ?? ''],
            ]);
            $stats[$resStatus]++;
        }

        return $stats;
    }
}
