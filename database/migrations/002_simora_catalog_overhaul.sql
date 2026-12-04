-- SimOra 2.0 Safe Idempotent Catalog Overhaul Migration

CREATE TABLE IF NOT EXISTS `migrations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` VARCHAR(160) NOT NULL,
  `executed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_migration_name` (`migration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `brands` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `slug` VARCHAR(140) NOT NULL,
  `logo` VARCHAR(255) DEFAULT NULL,
  `is_verified` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_brands_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `collections` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `slug` VARCHAR(140) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_collections_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `import_sources` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `source_name` VARCHAR(80) NOT NULL,
  `source_url` VARCHAR(255) NOT NULL,
  `is_enabled` TINYINT(1) NOT NULL DEFAULT 1,
  `last_sync_at` TIMESTAMP NULL DEFAULT NULL,
  `status` ENUM('idle','running','success','failed') NOT NULL DEFAULT 'idle',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_source_name` (`source_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `import_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `source_id` INT UNSIGNED NOT NULL,
  `import_started_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `import_completed_at` TIMESTAMP NULL DEFAULT NULL,
  `records_fetched` INT UNSIGNED NOT NULL DEFAULT 0,
  `records_inserted` INT UNSIGNED NOT NULL DEFAULT 0,
  `records_updated` INT UNSIGNED NOT NULL DEFAULT 0,
  `records_skipped` INT UNSIGNED NOT NULL DEFAULT 0,
  `errors` TEXT DEFAULT NULL,
  `status` ENUM('running','completed','failed') NOT NULL DEFAULT 'running',
  PRIMARY KEY (`id`),
  KEY `idx_import_logs_source` (`source_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `import_sources` (`source_name`, `source_url`, `is_enabled`) VALUES
('dummyjson', 'https://dummyjson.com/products', 1),
('fakestore', 'https://fakestoreapi.com/products', 1),
('jsonfakery', 'https://jsonfakery.com/products', 1),
('indian_demo_catalog', 'local://indian-catalog-seeder', 1);

INSERT IGNORE INTO `collections` (`name`, `slug`, `description`) VALUES
('Wedding Season', 'wedding-season', 'Bridal lehengas, silk sarees, and wedding sherwanis'),
('Festive Edit', 'festive-edit', 'Diwali, Navratri, and Eid ethnic wear'),
('Under ₹499', 'under-499', 'Everyday essentials under ₹499'),
('Under ₹999', 'under-999', 'Curated fashion & accessories under ₹999'),
('Handmade in India', 'handmade-in-india', 'Artisan juttis, Kolhapuris, and brass decor');
