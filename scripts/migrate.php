<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/config/env.php';
require_once __DIR__ . '/../app/config/database.php';

$pdo = Database::getConnection();
$pdo->exec('CREATE TABLE IF NOT EXISTS `migrations` (`id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `migration` VARCHAR(160) NOT NULL UNIQUE, `executed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP)');

$applied = $pdo->query('SELECT migration FROM migrations')->fetchAll(PDO::FETCH_COLUMN);

$files = glob(__DIR__ . '/../database/migrations/*.sql');
sort($files);

foreach ($files as $file) {
    $name = basename($file);
    if (in_array($name, $applied, true)) {
        echo "Skipping already applied: {$name}\n";
        continue;
    }
    echo "Running migration: {$name}...\n";
    $sql = file_get_contents($file);
    $pdo->exec($sql);
    $pdo->prepare('INSERT INTO migrations (migration) VALUES (?)')->execute([$name]);
    echo "Applied: {$name}\n";
}

// Safely add new columns to products & product_images if missing
$alterColumns = [
    'products' => [
        'source_type' => "ALTER TABLE products ADD COLUMN source_type ENUM('seller','api','demo') NOT NULL DEFAULT 'demo'",
        'source_name' => "ALTER TABLE products ADD COLUMN source_name VARCHAR(80) DEFAULT 'indian_demo_catalog'",
        'external_product_id' => "ALTER TABLE products ADD COLUMN external_product_id VARCHAR(120) DEFAULT NULL",
        'is_indian_product' => "ALTER TABLE products ADD COLUMN is_indian_product TINYINT(1) NOT NULL DEFAULT 0",
        'is_demo' => "ALTER TABLE products ADD COLUMN is_demo TINYINT(1) NOT NULL DEFAULT 1",
        'material' => "ALTER TABLE products ADD COLUMN material VARCHAR(80) DEFAULT NULL",
        'gender' => "ALTER TABLE products ADD COLUMN gender ENUM('women','men','kids','unisex') DEFAULT 'unisex'",
        'occasion' => "ALTER TABLE products ADD COLUMN occasion VARCHAR(80) DEFAULT NULL",
    ],
    'product_images' => [
        'image_hash' => "ALTER TABLE product_images ADD COLUMN image_hash VARCHAR(64) DEFAULT NULL",
        'source_name' => "ALTER TABLE product_images ADD COLUMN source_name VARCHAR(80) DEFAULT NULL",
    ],
];

foreach ($alterColumns as $table => $cols) {
    $existing = $pdo->query("SHOW COLUMNS FROM `{$table}`")->fetchAll(PDO::FETCH_COLUMN);
    foreach ($cols as $col => $ddl) {
        if (!in_array($col, $existing, true)) {
            $pdo->exec($ddl);
            echo "Added column {$table}.{$col}\n";
        }
    }
}
echo "All migrations complete.\n";
