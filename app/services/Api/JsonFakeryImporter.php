<?php
declare(strict_types=1);

class JsonFakeryImporter implements ImporterInterface
{
    public function getSourceName(): string { return 'jsonfakery'; }

    public function import(): array
    {
        $pdo = Database::getConnection();
        $sellerId = (int)($pdo->query('SELECT id FROM seller_profiles WHERE approval_status = "approved" LIMIT 1')->fetchColumn() ?: 1);
        $catMap = $pdo->query('SELECT slug, id FROM categories')->fetchAll(PDO::FETCH_KEY_PAIR);

        $stats = ['fetched' => 0, 'inserted' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => []];
        $res = ProductImportService::fetchJsonWithRetry('https://jsonfakery.com/products/random/50');
        if (!$res) {
            $stats['errors'][] = 'JSONFakery API unreachable.';
            return $stats;
        }

        $items = $res['data'] ?? $res;
        foreach ($items as $idx => $p) {
            if (!is_array($p)) {
                continue;
            }
            $stats['fetched']++;
            $extId = (string)($p['id'] ?? $idx + 1);
            $title = $p['name'] ?? $p['title'] ?? 'Fakery Product #' . $extId;
            $priceInr = round((float)($p['price'] ?? rand(15, 90)) * 84, 2);

            $resStatus = ProductImportService::upsertProduct($pdo, [
                'seller_id'           => $sellerId,
                'category_id'         => $catMap['accessories'] ?? 1,
                'name'                => $title,
                'slug'                => slugify($title) . '-jf-' . $extId,
                'sku'                 => 'JF-' . $extId,
                'brand'               => 'JSONFakery Demo',
                'short_description'   => substr($p['description'] ?? 'Curated demo item.', 0, 280),
                'description'         => $p['description'] ?? 'Curated demo item.',
                'regular_price'       => $priceInr,
                'sale_price'          => round($priceInr * 0.88, 2),
                'stock_qty'           => rand(10, 60),
                'source_type'         => 'api',
                'source_name'         => 'jsonfakery',
                'external_product_id' => $extId,
                'images'              => [$p['image'] ?? $p['thumbnail'] ?? ''],
            ]);
            $stats[$resStatus]++;
        }

        return $stats;
    }
}
