<?php
declare(strict_types=1);

class ProductImageService
{
    public static function audit(PDO $pdo): array
    {
        $total = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
        $missing = (int)$pdo->query('SELECT COUNT(*) FROM products p LEFT JOIN product_images pi ON p.id = pi.product_id WHERE pi.id IS NULL')->fetchColumn();
        $dupHashes = (int)$pdo->query('SELECT COUNT(*) FROM (SELECT image_hash FROM product_images WHERE is_primary = 1 AND image_hash IS NOT NULL GROUP BY image_hash HAVING COUNT(*) > 1) t')->fetchColumn();

        return [
            'total_products'   => $total,
            'valid_images'     => $total - $missing,
            'missing_images'   => $missing,
            'duplicate_hashes' => $dupHashes,
        ];
    }
}
