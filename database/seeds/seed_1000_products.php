<?php
declare(strict_types=1);

/**
 * SimOra 1,000+ Product & Indian Demo Users Seeder
 * Usage: php database/seeds/seed_1000_products.php
 */

require_once __DIR__ . '/../../app/config/env.php';
require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/helpers/functions.php';

$pdo = Database::getConnection();
$hash = password_hash('Password@123', PASSWORD_BCRYPT, ['cost' => 12]);

echo "Seeding Indian demo users...\n";
$indianUsers = [
    ['Aarav Sharma', 'aarav@simora.com', '+91-9876543210', 'customer', 'active', 'https://i.pravatar.cc/150?img=11'],
    ['Priya Patel', 'priya@simora.com', '+91-9876543211', 'customer', 'active', 'https://i.pravatar.cc/150?img=5'],
    ['Vikram Singh', 'vikram@simora.com', '+91-9876543212', 'customer', 'active', 'https://i.pravatar.cc/150?img=12'],
    ['Rohan Kapoor', 'rohan@simora.com', '+91-9876543213', 'seller', 'active', 'https://i.pravatar.cc/150?img=14'],
    ['Ananya Verma', 'ananya@simora.com', '+91-9876543214', 'seller', 'active', 'https://i.pravatar.cc/150?img=9'],
];

$userStmt = $pdo->prepare('INSERT IGNORE INTO users (name, email, password, phone, role, status, avatar, email_verified_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())');
foreach ($indianUsers as $u) {
    $userStmt->execute([$u[0], $u[1], $hash, $u[2], $u[3], $u[4], $u[5]]);
}

// Ensure seller profiles for Rohan & Ananya
$sellerStmt = $pdo->prepare('INSERT IGNORE INTO seller_profiles (user_id, store_name, store_slug, owner_name, business_email, business_phone, business_address, store_description, approval_status, is_visible, rating_avg) VALUES (?, ?, ?, ?, ?, ?, ?, ?, "approved", 1, 4.85)');
$rohanId = $pdo->query("SELECT id FROM users WHERE email = 'rohan@simora.com'")->fetchColumn();
$ananyaId = $pdo->query("SELECT id FROM users WHERE email = 'ananya@simora.com'")->fetchColumn();
if ($rohanId) {
    $sellerStmt->execute([$rohanId, 'Kapoor Couture', 'kapoor-couture', 'Rohan Kapoor', 'rohan@simora.com', '+91-9876543213', 'Linking Road, Mumbai, MH', 'Contemporary Indian & western luxury menswear and footwear.']);
}
if ($ananyaId) {
    $sellerStmt->execute([$ananyaId, 'Verma Lifestyle', 'verma-lifestyle', 'Ananya Verma', 'ananya@simora.com', '+91-9876543214', 'Khan Market, New Delhi, DL', 'Curated womenswear, kids fashion, beauty, and home essentials.']);
}

echo "Seeding additional categories (Kids, Electronics, Beauty, Home, Sports)...\n";
$extraCats = [
    ['Kids', 'kids', 'fa-child', 11],
    ['Electronics', 'electronics', 'fa-headphones', 12],
    ['Beauty & Skincare', 'beauty-skincare', 'fa-wand-magic-sparkles', 13],
    ['Home & Living', 'home-living', 'fa-couch', 14],
    ['Sports & Fitness', 'sports-fitness', 'fa-dumbbell', 15],
];
$catStmt = $pdo->prepare('INSERT IGNORE INTO categories (name, slug, icon, sort_order) VALUES (?, ?, ?, ?)');
foreach ($extraCats as $c) {
    $catStmt->execute($c);
}

$catIds = $pdo->query('SELECT id, name FROM categories WHERE is_active = 1')->fetchAll(PDO::FETCH_KEY_PAIR);
$sellerIds = $pdo->query('SELECT id FROM seller_profiles WHERE approval_status = "approved"')->fetchAll(PDO::FETCH_COLUMN);

$adjectives = ['Classic', 'Modern', 'Minimalist', 'Luxury', 'Tailored', 'Relaxed', 'Organic', 'Signature', 'Essential', 'Artisan', 'Urban', 'Premium', 'Vintage', 'Sleek', 'Cozy'];
$itemsByCategory = [
    'Women' => ['Silk Blouse', 'Cashmere Sweater', 'Midi Skirt', 'Wrap Cardigan', 'Linen Jumpsuit'],
    'Men' => ['Oxford Shirt', 'Chino Trousers', 'Polo Tee', 'Denim Jacket', 'Merino Pullover'],
    'Kids' => ['Cotton Hoodie', 'Denim Overalls', 'Printed Tee', 'Sneakers', 'Puffer Vest'],
    'Dresses' => ['Floral Maxi Dress', 'Satin Slip Dress', 'Linen Sundress', 'Pleated Midi Dress'],
    'Tops' => ['Supima Crewneck', 'Poplin Shirt', 'Ribbed Tank', 'Knit Polo'],
    'Bottoms' => ['Wide-Leg Trousers', 'Selvedge Jeans', 'Pleated Shorts', 'Cargo Pants'],
    'Outerwear' => ['Wool Overcoat', 'Trench Coat', 'Quilted Jacket', 'Bomber Jacket'],
    'Accessories' => ['Leather Tote', 'Silk Scarf', 'Polarized Sunglasses', 'Chronograph Watch'],
    'Shoes' => ['Leather Sneakers', 'Suede Loafers', 'Chelsea Boots', 'Block Heel Sandals'],
    'Electronics' => ['Wireless ANC Headphones', 'Smartwatch Pro', 'Bluetooth Speaker', 'USB-C Hub'],
    'Beauty & Skincare' => ['Vitamin C Serum', 'Hydrating Mist', 'Botanical Cleanser', 'Lip Tint Set'],
    'Home & Living' => ['Ceramic Vase', 'Soy Wax Candle', 'Linen Throw Blanket', 'Brass Table Lamp'],
    'Sports & Fitness' => ['Yoga Mat Pro', 'Running Shorts', 'Insulated Bottle', 'Training Hoodie'],
];

$images = [
    'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1586363104862-3a5e2ab60d99?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=600&q=80',
];

$brands = ['Atelier Vance', 'Thorne & Co.', 'Kapoor Couture', 'Verma Lifestyle', 'SimOra Studio'];

echo "Seeding 1,000 products...\n";
$pdo->beginTransaction();
$prodStmt = $pdo->prepare(
    'INSERT INTO products (seller_id, category_id, name, slug, sku, brand, short_description, description, regular_price, sale_price, stock_qty, status, is_featured, is_trending, is_new_arrival, rating_avg, rating_count, sales_count)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "active", ?, ?, ?, ?, ?, ?)'
);
$imgStmt = $pdo->prepare('INSERT INTO product_images (product_id, image_path, is_primary, sort_order) VALUES (?, ?, 1, 1)');

$catEntries = [];
foreach ($catIds as $cid => $cname) {
    $catEntries[] = [$cid, $cname];
}

for ($i = 1; $i <= 1000; $i++) {
    [$cid, $cname] = $catEntries[array_rand($catEntries)];
    $pool = $itemsByCategory[$cname] ?? ['Signature Piece', 'Everyday Essential', 'Studio Edition'];
    $adj = $adjectives[array_rand($adjectives)];
    $baseItem = $pool[array_rand($pool)];
    $name = "{$adj} {$baseItem} #{$i}";
    $slug = slugify($name) . '-' . $i;
    $sku = 'SIM-BULK-' . str_pad((string)$i, 4, '0', STR_PAD_LEFT);
    $sellerId = $sellerIds[array_rand($sellerIds)];
    $brand = $brands[array_rand($brands)];
    $regPrice = rand(25, 290) + 0.99;
    $salePrice = (rand(0, 1) === 1) ? round($regPrice * 0.8, 2) : null;
    $stock = rand(5, 100);
    $featured = rand(0, 4) === 0 ? 1 : 0;
    $trending = rand(0, 3) === 0 ? 1 : 0;
    $newArr = rand(0, 2) === 0 ? 1 : 0;
    $rating = round(rand(40, 50) / 10, 2);
    $ratingCount = rand(5, 80);
    $salesCount = rand(10, 250);

    $prodStmt->execute([
        $sellerId, $cid, $name, $slug, $sku, $brand,
        "Curated {$cname} piece crafted for comfort and modern style.",
        "Designed by {$brand} for the SimOra marketplace. Premium materials and lasting finish.",
        $regPrice, $salePrice, $stock, $featured, $trending, $newArr, $rating, $ratingCount, $salesCount
    ]);
    $pid = (int)$pdo->lastInsertId();
    $imgStmt->execute([$pid, $images[array_rand($images)]]);
}

$pdo->commit();
echo "Done! 1,000 products and Indian demo users seeded successfully.\n";
