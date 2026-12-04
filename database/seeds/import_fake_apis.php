<?php
declare(strict_types=1);

/**
 * SimOra Fake API + Indian & Modern Collection Importer
 * Fetches from DummyJSON & FakeStoreAPI + generates 500+ products per major collection
 * Usage: php database/seeds/import_fake_apis.php
 */

require_once __DIR__ . '/../../app/config/env.php';
require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/helpers/functions.php';

$pdo = Database::getConnection();
$sellerIds = $pdo->query('SELECT id FROM seller_profiles WHERE approval_status = "approved"')->fetchAll(PDO::FETCH_COLUMN);
$catMap = $pdo->query('SELECT slug, id FROM categories')->fetchAll(PDO::FETCH_KEY_PAIR);

$prodStmt = $pdo->prepare(
    'INSERT IGNORE INTO products (seller_id, category_id, name, slug, sku, brand, short_description, description, regular_price, sale_price, stock_qty, status, is_featured, is_trending, is_new_arrival, rating_avg, rating_count, sales_count)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "active", ?, ?, ?, ?, ?, ?)'
);
$imgStmt = $pdo->prepare('INSERT INTO product_images (product_id, image_path, is_primary, sort_order) VALUES (?, ?, 1, 1)');

function fetchJson(string $url): array
{
    $ctx = stream_context_create(['http' => ['timeout' => 10, 'ignore_errors' => true]]);
    $raw = @file_get_contents($url, false, $ctx);
    if (!$raw) {
        return [];
    }
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

$imported = 0;

// 1. Import from DummyJSON
echo "Fetching from DummyJSON API...\n";
$dj = fetchJson('https://dummyjson.com/products?limit=194');
foreach ($dj['products'] ?? [] as $p) {
    $catSlug = match (true) {
        str_contains($p['category'] ?? '', 'women') || str_contains($p['category'] ?? '', 'dress') => 'women',
        str_contains($p['category'] ?? '', 'men') || str_contains($p['category'] ?? '', 'shirt') => 'men',
        str_contains($p['category'] ?? '', 'shoe') => 'shoes',
        str_contains($p['category'] ?? '', 'beauty') || str_contains($p['category'] ?? '', 'skin') => 'beauty-skincare',
        str_contains($p['category'] ?? '', 'laptop') || str_contains($p['category'] ?? '', 'phone') => 'electronics',
        default => 'accessories',
    };
    $cid = $catMap[$catSlug] ?? ($catMap['new-arrivals'] ?? 1);
    $sid = $sellerIds[array_rand($sellerIds)];
    $price = (float)($p['price'] ?? 49.99);
    $sale = round($price * (1 - ((float)($p['discountPercentage'] ?? 10) / 100)), 2);
    $slug = slugify($p['title'] ?? 'item') . '-dj-' . ($p['id'] ?? rand(100, 999));
    $sku = 'DJ-' . ($p['id'] ?? rand(1000, 9999));

    $prodStmt->execute([
        $sid, $cid, $p['title'], $slug, $sku, $p['brand'] ?? 'SimOra Global',
        substr($p['description'] ?? '', 0, 280), $p['description'] ?? '',
        $price, $sale, (int)($p['stock'] ?? 25),
        1, 1, 1, (float)($p['rating'] ?? 4.5), rand(10, 90), rand(20, 200)
    ]);
    $pid = (int)$pdo->lastInsertId();
    if ($pid > 0) {
        $imgStmt->execute([$pid, $p['thumbnail'] ?? ($p['images'][0] ?? '')]);
        $imported++;
    }
}

// 2. Import from FakeStoreAPI
echo "Fetching from FakeStoreAPI...\n";
$fs = fetchJson('https://fakestoreapi.com/products');
foreach ($fs as $p) {
    $catSlug = match (true) {
        str_contains($p['category'] ?? '', 'women') => 'women',
        str_contains($p['category'] ?? '', 'men') => 'men',
        str_contains($p['category'] ?? '', 'electronics') => 'electronics',
        default => 'accessories',
    };
    $cid = $catMap[$catSlug] ?? 1;
    $sid = $sellerIds[array_rand($sellerIds)];
    $price = (float)($p['price'] ?? 39.99);
    $slug = slugify($p['title'] ?? 'item') . '-fs-' . ($p['id'] ?? rand(100, 999));
    $sku = 'FS-' . ($p['id'] ?? rand(1000, 9999));

    $prodStmt->execute([
        $sid, $cid, $p['title'], $slug, $sku, 'SimOra Curated',
        substr($p['description'] ?? '', 0, 280), $p['description'] ?? '',
        $price, round($price * 0.85, 2), rand(15, 60),
        1, 1, 1, (float)($p['rating']['rate'] ?? 4.6), (int)($p['rating']['count'] ?? 35), rand(15, 150)
    ]);
    $pid = (int)$pdo->lastInsertId();
    if ($pid > 0) {
        $imgStmt->execute([$pid, $p['image'] ?? '']);
        $imported++;
    }
}

// 3. Seed 500+ Indian & Modern Fashion/Footwear Products per Major Collection
echo "Seeding Indian & Modern collections (Sarees, Kurtas, Lehengas, Kids, Footwear)...\n";
$collections = [
    'women' => [
        'items' => ['Banarasi Silk Saree', 'Kanjeevaram Saree', 'Chanderi Cotton Kurti', 'Anarkali Suit Set', 'Organza Lehenga Choli', 'Georgette Saree', 'Embroidered Palazzo Set'],
        'img'   => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=600&q=80',
    ],
    'men' => [
        'items' => ['Lucknowi Chikankari Kurta', 'Silk Sherwani Set', 'Nehru Jacket', 'Bandhgala Suit', 'Linen Pathani Kurta', 'Tailored Mandarin Shirt'],
        'img'   => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=600&q=80',
    ],
    'kids' => [
        'items' => ['Kids Silk Kurta Pajama', 'Girls Lehenga Choli', 'Festive Ethnic Set', 'Cotton Frock', 'Junior Denim Jacket', 'Kids Party Blazer'],
        'img'   => 'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?auto=format&fit=crop&w=600&q=80',
    ],
    'dresses' => [
        'items' => ['Bridal Velvet Lehenga', 'Indo-Western Gown', 'Festive Anarkali Dress', 'Floral Maxi Dress', 'Satin Cocktail Dress'],
        'img'   => 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=600&q=80',
    ],
    'shoes' => [
        'items' => ['Handcrafted Punjabi Jutti', 'Kolhapuri Leather Sandals', 'Embroidered Mojari', 'Minimalist Sneakers', 'Block Heel Sandals', 'Suede Loafers'],
        'img'   => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=600&q=80',
    ],
];

$adjectives = ['Royal', 'Festive', 'Handloom', 'Designer', 'Classic', 'Modern', 'Heritage', 'Silk', 'Artisan', 'Signature'];
$pdo->beginTransaction();
foreach ($collections as $slugKey => $cfg) {
    $cid = $catMap[$slugKey] ?? 1;
    for ($i = 1; $i <= 500; $i++) {
        $adj = $adjectives[array_rand($adjectives)];
        $item = $cfg['items'][array_rand($cfg['items'])];
        $name = "{$adj} {$item} #{$i}";
        $slug = slugify($name) . '-' . $slugKey . '-' . $i;
        $sku = 'IND-' . strtoupper(substr($slugKey, 0, 3)) . '-' . str_pad((string)$i, 4, '0', STR_PAD_LEFT);
        $sid = $sellerIds[array_rand($sellerIds)];
        $reg = rand(35, 320) + 0.99;
        $sale = round($reg * 0.80, 2);

        $prodStmt->execute([
            $sid, $cid, $name, $slug, $sku, 'SimOra India Studio',
            "Authentic {$item} crafted for modern and festive occasions.",
            "Handpicked {$item} from our Indian & Modern collection. Premium fabric and fine detailing.",
            $reg, $sale, rand(10, 90),
            $i <= 8 ? 1 : 0, $i <= 12 ? 1 : 0, 1,
            round(rand(42, 50) / 10, 2), rand(10, 120), rand(20, 300)
        ]);
        $pid = (int)$pdo->lastInsertId();
        if ($pid > 0) {
            $imgStmt->execute([$pid, $cfg['img']]);
            $imported++;
        }
    }
}
$pdo->commit();

echo "Import complete! Total new products added: {$imported}\n";
