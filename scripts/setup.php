<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/config/env.php';
require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/services/ProductImportService.php';
require_once __DIR__ . '/../app/services/Api/DummyJsonImporter.php';
require_once __DIR__ . '/../app/services/Api/FakeStoreImporter.php';
require_once __DIR__ . '/../app/services/Api/JsonFakeryImporter.php';
require_once __DIR__ . '/../app/services/IndianCatalogSeeder.php';
require_once __DIR__ . '/../app/services/ProductImageService.php';

echo "=== SimOra 2.0 Full Setup ===\n";
require __DIR__ . '/migrate.php';

$pdo = Database::getConnection();
foreach ([new DummyJsonImporter(), new FakeStoreImporter(), new JsonFakeryImporter()] as $importer) {
    echo "Importing from {$importer->getSourceName()}...\n";
    $res = $importer->import();
    echo "  Fetched: {$res['fetched']}, Inserted: {$res['inserted']}, Updated: {$res['updated']}, Errors: " . count($res['errors']) . "\n";
}

echo "Seeding Indian Demo Catalog to 10,000+ products...\n";
$seeded = IndianCatalogSeeder::seedProducts($pdo, 10000);
echo "Seeded {$seeded} Indian demo products.\n";

$audit = ProductImageService::audit($pdo);
echo "=== Catalog & Image Audit ===\n";
print_r($audit);
