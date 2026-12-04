<?php
declare(strict_types=1);

class IndianCatalogSeeder
{
    public static function seedCategories(PDO $pdo): void
    {
        $cats = [
            ['Women\'s Ethnic Wear', 'womens-ethnic', 'fa-person-dress'],
            ['Banarasi Sarees', 'banarasi-sarees', 'fa-sparkles'],
            ['Kanjivaram Sarees', 'kanjivaram-sarees', 'fa-sparkles'],
            ['Chanderi Sarees', 'chanderi-sarees', 'fa-sparkles'],
            ['Anarkali Kurtis', 'anarkali-kurtis', 'fa-vest'],
            ['Chikankari Kurtis', 'chikankari-kurtis', 'fa-vest'],
            ['Palazzo Suits', 'palazzo-suits', 'fa-vest'],
            ['Sharara Suits', 'sharara-suits', 'fa-vest'],
            ['Lehenga Choli', 'lehenga-choli', 'fa-crown'],
            ['Bridal Lehengas', 'bridal-lehengas', 'fa-crown'],
            ['Men\'s Ethnic Wear', 'mens-ethnic', 'fa-shirt'],
            ['Cotton Kurtas', 'cotton-kurtas', 'fa-shirt'],
            ['Silk Kurtas', 'silk-kurtas', 'fa-shirt'],
            ['Sherwanis', 'sherwanis', 'fa-user-tie'],
            ['Nehru Jackets', 'nehru-jackets', 'fa-user-tie'],
            ['Bandhgalas', 'bandhgalas', 'fa-user-tie'],
            ['Women\'s Western Wear', 'womens-western', 'fa-person-dress'],
            ['Maxi Dresses', 'maxi-dresses', 'fa-person-dress'],
            ['Midi Dresses', 'midi-dresses', 'fa-person-dress'],
            ['Co-Ord Sets', 'co-ord-sets', 'fa-shirt'],
            ['Men\'s Western Wear', 'mens-western', 'fa-shirt'],
            ['Formal Shirts', 'formal-shirts', 'fa-shirt'],
            ['Chinos', 'chinos', 'fa-socks'],
            ['Footwear', 'footwear', 'fa-shoe-prints'],
            ['Punjabi Juttis', 'punjabi-juttis', 'fa-shoe-prints'],
            ['Kolhapuri Chappals', 'kolhapuri-chappals', 'fa-shoe-prints'],
            ['Block Heels', 'block-heels', 'fa-shoe-prints'],
            ['Sneakers', 'sneakers', 'fa-shoe-prints'],
            ['Jewellery', 'jewellery', 'fa-gem'],
            ['Kundan Jewellery', 'kundan-jewellery', 'fa-gem'],
            ['Oxidised Jewellery', 'oxidised-jewellery', 'fa-gem'],
            ['Jhumkas', 'jhumkas', 'fa-gem'],
            ['Handbags', 'handbags', 'fa-bag-shopping'],
            ['Tote Bags', 'tote-bags', 'fa-bag-shopping'],
            ['Beauty & Personal Care', 'beauty-personal-care', 'fa-wand-magic-sparkles'],
            ['Home & Living', 'home-living', 'fa-couch'],
            ['Brass Decor', 'brass-decor', 'fa-couch'],
            ['Electronics', 'electronics', 'fa-headphones'],
            ['Kitchen & Dining', 'kitchen-dining', 'fa-utensils'],
            ['Kids Ethnic Wear', 'kids-ethnic', 'fa-child'],
        ];

        $stmt = $pdo->prepare('INSERT IGNORE INTO categories (name, slug, icon, is_active) VALUES (?, ?, ?, 1)');
        foreach ($cats as $c) {
            $stmt->execute($c);
        }
    }

    public static function seedProducts(PDO $pdo, int $targetCount = 10000): int
    {
        self::seedCategories($pdo);
        $current = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
        if ($current >= $targetCount) {
            return 0;
        }

        $needed = $targetCount - $current;
        $sellerId = (int)($pdo->query('SELECT id FROM seller_profiles WHERE approval_status = "approved" LIMIT 1')->fetchColumn() ?: 1);
        $catIds = $pdo->query('SELECT slug, id FROM categories WHERE is_active = 1')->fetchAll(PDO::FETCH_KEY_PAIR);

        $colors = ['Maroon', 'Wine', 'Navy Blue', 'Emerald Green', 'Mustard', 'Beige', 'Ivory', 'Pink', 'Royal Blue', 'Black'];
        $materials = ['Banarasi Silk', 'Pure Cotton', 'Georgette', 'Rayon', 'Chanderi', 'Linen', 'Velvet', 'Organza', 'Leather'];
        $occasions = ['Festive', 'Wedding', 'Casual', 'Partywear', 'Office', 'Traditional'];

        $templates = [
            ['women', 'womens-ethnic', 'Saree with Zari Border', 1499, 3999, 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=600&q=80'],
            ['women', 'anarkali-kurtis', 'Embroidered Anarkali Kurti', 799, 2499, 'https://images.unsplash.com/photo-1583391733956-6c78276477e2?auto=format&fit=crop&w=600&q=80'],
            ['women', 'lehenga-choli', 'Festive Lehenga Choli Set', 2499, 7999, 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=600&q=80'],
            ['men', 'cotton-kurtas', 'Kurta Pajama Set', 899, 2299, 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=600&q=80'],
            ['men', 'sherwanis', 'Embroidered Wedding Sherwani', 3999, 9999, 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=600&q=80'],
            ['kids', 'kids-ethnic', 'Kids Festive Ethnic Set', 599, 1499, 'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?auto=format&fit=crop&w=600&q=80'],
            ['women', 'punjabi-juttis', 'Handcrafted Punjabi Jutti', 499, 1499, 'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?auto=format&fit=crop&w=600&q=80'],
            ['men', 'kolhapuri-chappals', 'Handmade Kolhapuri Chappal', 599, 1699, 'https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=600&q=80'],
            ['women', 'kundan-jewellery', 'Kundan Bridal Necklace Set', 999, 3499, 'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&w=600&q=80'],
            ['unisex', 'brass-decor', 'Handcrafted Brass Diya Set', 399, 1299, 'https://images.unsplash.com/photo-1602874801007-bd458bb1b8b6?auto=format&fit=crop&w=600&q=80'],
        ];

        $prodStmt = $pdo->prepare(
            'INSERT IGNORE INTO products (seller_id, category_id, name, slug, sku, brand, short_description, description, regular_price, sale_price, stock_qty, status, is_featured, is_trending, is_new_arrival, rating_avg, rating_count, source_type, source_name, external_product_id, is_indian_product, is_demo, material, gender, occasion)
             VALUES (?, ?, ?, ?, ?, "SimOra Demo Collection", ?, ?, ?, ?, ?, "active", ?, ?, 1, ?, ?, "demo", "indian_demo_catalog", ?, 1, 1, ?, ?, ?)'
        );
        $imgStmt = $pdo->prepare('INSERT INTO product_images (product_id, image_path, is_primary, sort_order, image_hash, source_name) VALUES (?, ?, 1, 1, ?, "indian_demo_catalog")');

        $pdo->beginTransaction();
        $inserted = 0;
        for ($i = 1; $i <= $needed; $i++) {
            $tpl = $templates[$i % count($templates)];
            [$gender, $catSlug, $baseTitle, $minP, $maxP, $img] = $tpl;
            $cid = $catIds[$catSlug] ?? 1;
            $color = $colors[$i % count($colors)];
            $mat = $materials[$i % count($materials)];
            $occ = $occasions[$i % count($occasions)];
            $num = $current + $i;

            $name = "{$color} {$mat} {$baseTitle} ({$occ} Edit #{$num})";
            $slug = slugify("{$color}-{$mat}-{$baseTitle}-{$num}");
            $sku = 'SIM-IND-' . str_pad((string)$num, 6, '0', STR_PAD_LEFT);
            $reg = rand($minP, $maxP);
            $sale = round($reg * 0.82, 2);

            $prodStmt->execute([
                $sellerId, $cid, $name, $slug, $sku,
                "{$occ} {$mat} {$baseTitle} in {$color}.",
                "Demo catalog item: {$name}. Crafted in {$mat} for {$occ} occasions.",
                $reg, $sale, rand(10, 80),
                $i <= 12 ? 1 : 0, $i <= 20 ? 1 : 0,
                round(rand(40, 50) / 10, 2), rand(5, 95),
                "IND-{$num}", $mat, $gender, $occ
            ]);
            $pid = (int)$pdo->lastInsertId();
            if ($pid > 0) {
                $imgStmt->execute([$pid, $img, hash('sha256', $img)]);
                $inserted++;
            }
            if ($i % 1000 === 0) {
                $pdo->commit();
                $pdo->beginTransaction();
            }
        }
        $pdo->commit();
        return $inserted;
    }
}
