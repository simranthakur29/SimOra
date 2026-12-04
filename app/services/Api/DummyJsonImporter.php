<?php
declare(strict_types=1);

class DummyJsonImporter implements ImporterInterface
{
    public function getSourceName(): string { return 'dummyjson'; }

    public function import(): array
    {
        $pdo = Database::getConnection();
        $sellerId = (int)($pdo->query('SELECT id FROM seller_profiles WHERE approval_status = "approved" LIMIT 1')->fetchColumn() ?: 1);
        $catMap = $pdo->query('SELECT slug, id FROM categories')->fetchAll(PDO::FETCH_KEY_PAIR);

        $stats = ['fetched' => 0, 'inserted' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => []];
        $skip = 0;
        $limit = 50;

        do {
            $res = ProductImportService::fetchJsonWithRetry("https://dummyjson.com/products?limit={$limit}&skip={$skip}");
            if (!$res || empty($res['products'])) {
                if ($skip === 0) {
                    $stats['errors'][] = 'DummyJSON API unreachable or returned empty.';
                }
                break;
            }
            $total = (int)($res['total'] ?? count($res['products']));
            foreach ($res['products'] as $p) {
                $stats['fetched']++;
                $cid = $catMap['accessories'] ?? 1;
                $priceInr = round((float)($p['price'] ?? 10) * 84, 2);
                $saleInr = round($priceInr * (1 - ((float)($p['discountPercentage'] ?? 10) / 100)), 2);

                $resStatus = ProductImportService::upsertProduct($pdo, [
                    'seller_id'           => $sellerId,
                    'category_id'         => $cid,
                    'name'                => $p['title'] ?? 'Imported Product',
                    'slug'                => slugify($p['title'] ?? 'item') . '-dj-' . $p['id'],
                    'sku'                 => 'DJ-' . $p['id'],
                    'brand'               => $p['brand'] ?? 'DummyJSON Catalog',
                    'short_description'   => substr($p['description'] ?? '', 0, 280),
                    'description'         => $p['description'] ?? '',
                    'regular_price'       => $priceInr,
                    'sale_price'          => $saleInr,
                    'stock_qty'           => (int)($p['stock'] ?? 20),
                    'rating_avg'          => (float)($p['rating'] ?? 4.4),
                    'source_type'         => 'api',
                    'source_name'         => 'dummyjson',
                    'external_product_id' => (string)$p['id'],
                    'images'              => $p['images'] ?? [$p['thumbnail'] ?? ''],
                ]);
                $stats[$resStatus]++;
            }
            $skip += $limit;
        } while ($skip < $total);

        return $stats;
    }
}
