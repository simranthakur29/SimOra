<?php
declare(strict_types=1);

interface ImporterInterface
{
    public function getSourceName(): string;
    public function import(): array;
}

class ProductImportService
{
    public static function fetchJsonWithRetry(string $url, int $timeout = 10, int $retries = 2): ?array
    {
        for ($attempt = 0; $attempt <= $retries; $attempt++) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => $timeout,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_USERAGENT      => 'SimOra-Catalog-Importer/2.0',
            ]);
            $body = curl_exec($ch);
            $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($body !== false && $code >= 200 && $code < 300) {
                $decoded = json_decode($body, true);
                if (is_array($decoded)) {
                    return $decoded;
                }
            }
            usleep(250000 * ($attempt + 1));
        }
        return null;
    }

    public static function upsertProduct(PDO $pdo, array $data): string
    {
        $check = $pdo->prepare('SELECT id FROM products WHERE source_name = ? AND external_product_id = ? LIMIT 1');
        $check->execute([$data['source_name'], $data['external_product_id']]);
        $existingId = $check->fetchColumn();

        if ($existingId) {
            $pdo->prepare('UPDATE products SET name = ?, regular_price = ?, sale_price = ?, description = ?, updated_at = NOW() WHERE id = ?')
                ->execute([$data['name'], $data['regular_price'], $data['sale_price'], $data['description'], $existingId]);
            return 'updated';
        }

        $stmt = $pdo->prepare(
            'INSERT IGNORE INTO products (seller_id, category_id, name, slug, sku, brand, short_description, description, regular_price, sale_price, stock_qty, status, is_featured, is_trending, is_new_arrival, rating_avg, rating_count, source_type, source_name, external_product_id, is_indian_product, is_demo)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "active", ?, ?, 1, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['seller_id'],
            $data['category_id'],
            $data['name'],
            $data['slug'],
            $data['sku'],
            $data['brand'],
            $data['short_description'],
            $data['description'],
            $data['regular_price'],
            $data['sale_price'],
            $data['stock_qty'],
            $data['is_featured'] ?? 0,
            $data['is_trending'] ?? 0,
            $data['rating_avg'] ?? 4.5,
            $data['rating_count'] ?? 15,
            $data['source_type'],
            $data['source_name'],
            $data['external_product_id'],
            $data['is_indian_product'] ?? 0,
            $data['is_demo'] ?? 1,
        ]);

        $pid = (int)$pdo->lastInsertId();
        if ($pid > 0 && !empty($data['images'])) {
            $imgStmt = $pdo->prepare('INSERT INTO product_images (product_id, image_path, is_primary, sort_order, image_hash, source_name) VALUES (?, ?, ?, ?, ?, ?)');
            foreach ($data['images'] as $idx => $imgUrl) {
                if (!empty($imgUrl)) {
                    $imgStmt->execute([$pid, $imgUrl, $idx === 0 ? 1 : 0, $idx + 1, hash('sha256', $imgUrl), $data['source_name']]);
                }
            }
            return 'inserted';
        }
        return 'skipped';
    }
}
