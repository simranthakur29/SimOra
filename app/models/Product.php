<?php
declare(strict_types=1);

class Product
{
    public static function list(array $filters = [], int $page = 1, int $perPage = 12): array
    {
        $pdo = Database::getConnection();
        $where = ['p.status = "active"', 'sp.approval_status = "approved"'];
        $params = [];

        if (!empty($filters['category_slug'])) {
            if ($filters['category_slug'] === 'new-arrivals') {
                $where[] = 'p.is_new_arrival = 1';
            } elseif ($filters['category_slug'] === 'sale') {
                $where[] = 'p.sale_price IS NOT NULL AND p.sale_price < p.regular_price';
            } else {
                $where[] = 'c.slug = ?';
                $params[] = $filters['category_slug'];
            }
        }

        if (!empty($filters['q'])) {
            $where[] = '(p.name LIKE ? OR p.brand LIKE ? OR p.short_description LIKE ?)';
            $term = '%' . $filters['q'] . '%';
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
        }

        if (!empty($filters['min_price'])) {
            $where[] = 'COALESCE(p.sale_price, p.regular_price) >= ?';
            $params[] = (float)$filters['min_price'];
        }

        if (!empty($filters['max_price'])) {
            $where[] = 'COALESCE(p.sale_price, p.regular_price) <= ?';
            $params[] = (float)$filters['max_price'];
        }

        if (!empty($filters['in_stock'])) {
            $where[] = 'p.stock_qty > 0';
        }

        $orderBy = match ($filters['sort'] ?? 'featured') {
            'price_asc'  => 'COALESCE(p.sale_price, p.regular_price) ASC',
            'price_desc' => 'COALESCE(p.sale_price, p.regular_price) DESC',
            'newest'     => 'p.created_at DESC',
            'rating'     => 'p.rating_avg DESC',
            'bestselling'=> 'p.sales_count DESC',
            default      => 'p.is_featured DESC, p.sales_count DESC',
        };

        $whereSql = implode(' AND ', $where);
        $offset = ($page - 1) * $perPage;

        $countSql = "SELECT COUNT(*) FROM products p
                     JOIN categories c ON p.category_id = c.id
                     JOIN seller_profiles sp ON p.seller_id = sp.id
                     WHERE {$whereSql}";
        $countStmt = $pdo->prepare($countSql);
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug,
                       sp.store_name, sp.store_slug,
                       (SELECT image_path FROM product_images pi WHERE pi.product_id = p.id ORDER BY pi.is_primary DESC, pi.sort_order ASC LIMIT 1) AS primary_image
                FROM products p
                JOIN categories c ON p.category_id = c.id
                JOIN seller_profiles sp ON p.seller_id = sp.id
                WHERE {$whereSql}
                ORDER BY {$orderBy}
                LIMIT {$perPage} OFFSET {$offset}";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return [
            'items'       => $stmt->fetchAll(),
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => max(1, (int)ceil($total / $perPage)),
        ];
    }

    public static function findBySlug(string $slug): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug,
                    sp.store_name, sp.store_slug, sp.rating_avg AS seller_rating
             FROM products p
             JOIN categories c ON p.category_id = c.id
             JOIN seller_profiles sp ON p.seller_id = sp.id
             WHERE p.slug = ? AND p.status = "active" LIMIT 1'
        );
        $stmt->execute([$slug]);
        $product = $stmt->fetch();
        if (!$product) {
            return null;
        }

        $imgs = $pdo->prepare('SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order ASC');
        $imgs->execute([$product['id']]);
        $product['images'] = $imgs->fetchAll();

        $vars = $pdo->prepare('SELECT * FROM product_variants WHERE product_id = ?');
        $vars->execute([$product['id']]);
        $product['variants'] = $vars->fetchAll();

        $revs = $pdo->prepare('SELECT r.*, u.name AS reviewer_name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.product_id = ? AND r.status = "approved" ORDER BY r.created_at DESC');
        $revs->execute([$product['id']]);
        $product['reviews'] = $revs->fetchAll();

        return $product;
    }
}
