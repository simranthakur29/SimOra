<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/config/env.php';
require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/services/IndianCatalogSeeder.php';

$targetCount = isset($argv[1]) ? filter_var($argv[1], FILTER_VALIDATE_INT) : 1000;
if ($targetCount === false || $targetCount < 1 || $targetCount > 10000) {
    fwrite(STDERR, "Usage: php scripts/seed-products.php [target-count: 1-10000]\n");
    exit(1);
}

$pdo = Database::getConnection();
$before = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$inserted = IndianCatalogSeeder::seedProducts($pdo, $targetCount);
$after = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();

echo "Catalog before: {$before}\n";
echo "Products added: {$inserted}\n";
echo "Catalog now: {$after}\n";
