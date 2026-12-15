-- =============================================================================
-- FloraMetrics — Botanical Market & Export Intelligence Database Dump (MySQL/MariaDB)
-- Database: florametrics
-- =============================================================================

CREATE DATABASE IF NOT EXISTS `florametrics` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `florametrics`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `sourcing_batches`;
DROP TABLE IF EXISTS `analysis_notes`;
DROP TABLE IF EXISTS `plant_analyses`;
DROP TABLE IF EXISTS `botanical_categories`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `role` VARCHAR(255) NOT NULL DEFAULT 'researcher',
  `specialty` VARCHAR(255) NULL,
  `email_verified_at` TIMESTAMP NULL,
  `password` VARCHAR(255) NOT NULL,
  `remember_token` VARCHAR(100) NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `botanical_categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(80) NOT NULL,
  `slug` VARCHAR(90) NOT NULL,
  `typical_care` VARCHAR(60) NOT NULL DEFAULT 'sedang',
  `shipping_note` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `botanical_categories_name_unique` (`name`),
  UNIQUE KEY `botanical_categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `plant_analyses` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NULL,
  `category_id` BIGINT UNSIGNED NULL,
  `researcher_name` VARCHAR(255) NOT NULL,
  `common_name` VARCHAR(255) NOT NULL,
  `scientific_name` VARCHAR(255) NULL,
  `category` VARCHAR(255) NOT NULL,
  `origin_region` VARCHAR(255) NULL,
  `research_date` DATE NOT NULL,
  `care_difficulty` VARCHAR(255) NOT NULL DEFAULT 'sedang',
  `shipping_resilience` VARCHAR(255) NOT NULL DEFAULT 'medium',
  `exchange_rate_idr` INT UNSIGNED NOT NULL DEFAULT 16000,
  `local_price_min_idr` BIGINT UNSIGNED NOT NULL,
  `local_price_max_idr` BIGINT UNSIGNED NOT NULL,
  `global_price_min_usd` DECIMAL(10,2) NOT NULL,
  `global_price_max_usd` DECIMAL(10,2) NOT NULL,
  `estimated_logistics_idr` BIGINT UNSIGNED NOT NULL DEFAULT 120000,
  `estimated_margin_pct` DECIMAL(6,2) NOT NULL DEFAULT 0.00,
  `estimated_net_profit_idr` BIGINT NOT NULL DEFAULT 0,
  `primary_marketplace` VARCHAR(255) NOT NULL DEFAULT 'Etsy',
  `global_listing_url` VARCHAR(500) NULL,
  `local_supplier_url` VARCHAR(500) NULL,
  `google_trends_score` TINYINT UNSIGNED NOT NULL DEFAULT 50,
  `trend_direction` VARCHAR(255) NOT NULL DEFAULT 'growing',
  `monthly_search_volume` INT UNSIGNED NOT NULL DEFAULT 0,
  `keyword_competition` VARCHAR(255) NOT NULL DEFAULT 'medium',
  `local_stock_status` VARCHAR(255) NOT NULL DEFAULT 'moderate',
  `viability_score` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `recommendation` VARCHAR(255) NOT NULL DEFAULT 'watchlist',
  `workflow_status` VARCHAR(255) NOT NULL DEFAULT 'reviewed',
  `is_watchlisted` TINYINT(1) NOT NULL DEFAULT 0,
  `competitive_advantage` TEXT NULL,
  `risk_notes` TEXT NULL,
  `summary_analysis` TEXT NOT NULL,
  `specimen_photo_path` VARCHAR(255) NULL,
  `trend_chart_photo_path` VARCHAR(255) NULL,
  `marketplace_proof_photo_path` VARCHAR(255) NULL,
  `export_checklist` JSON NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  KEY `plant_analyses_category_index` (`category`),
  KEY `plant_analyses_viability_score_index` (`viability_score`),
  CONSTRAINT `plant_analyses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `plant_analyses_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `botanical_categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `analysis_notes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `plant_analysis_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `author_name` VARCHAR(255) NOT NULL,
  `note_type` VARCHAR(255) NOT NULL DEFAULT 'review',
  `body` TEXT NOT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `analysis_notes_plant_analysis_id_foreign` FOREIGN KEY (`plant_analysis_id`) REFERENCES `plant_analyses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `analysis_notes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sourcing_batches` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `plant_analysis_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `batch_code` VARCHAR(40) NOT NULL,
  `supplier_name` VARCHAR(120) NOT NULL,
  `target_qty` INT UNSIGNED NOT NULL DEFAULT 10,
  `agreed_unit_cost_idr` BIGINT UNSIGNED NOT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'planned',
  `target_ship_date` DATE NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sourcing_batches_batch_code_unique` (`batch_code`),
  CONSTRAINT `sourcing_batches_plant_analysis_id_foreign` FOREIGN KEY (`plant_analysis_id`) REFERENCES `plant_analyses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `sourcing_batches_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample Data (Password demo semua akun: "password")
INSERT INTO `users` (`id`, `name`, `email`, `role`, `specialty`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Nadia Kusuma', 'nadia@florametrics.test', 'lead_analyst', 'Aroids & Rare Variegata', '$2y$12$eImiTXuWVxfM37uY4JANjQ==', NOW(), NOW()),
(2, 'Dimas Pratama', 'dimas@florametrics.test', 'researcher', 'Anthurium & Endemic Flora', '$2y$12$eImiTXuWVxfM37uY4JANjQ==', NOW(), NOW()),
(3, 'Rina Sari', 'rina@florametrics.test', 'sourcing_specialist', 'Hoya, Caudex & Karantina Ekspor', '$2y$12$eImiTXuWVxfM37uY4JANjQ==', NOW(), NOW());

INSERT INTO `botanical_categories` (`id`, `name`, `slug`, `typical_care`, `shipping_note`, `created_at`, `updated_at`) VALUES
(1, 'Aroid', 'aroid', 'mudah', 'Bungkus akar dengan sphagnum moss lembap & kertas kraft.', NOW(), NOW()),
(2, 'Variegata', 'variegata', 'sedang', 'Jaga suhu kotak 18-24C agar bagian putih tidak browning.', NOW(), NOW()),
(3, 'Anthurium', 'anthurium', 'sedang', 'Lindungi helai daun beludru dengan tisu lembut dan penyangga.', NOW(), NOW()),
(4, 'Hoya', 'hoya', 'sulit', 'Gunakan ventilasi cukup dan hindari kelembapan berlebih.', NOW(), NOW()),
(5, 'Caudex & Succulent', 'caudex-succulent', 'mudah', 'Kirim kondisi bare-root kering agar umbi aman 14+ hari.', NOW(), NOW()),
(6, 'Orchid', 'orchid', 'sedang', 'Gunakan ekspres udara; lindungi batang lunak dari benturan.', NOW(), NOW()),
(7, 'Fern & Moss', 'fern-moss', 'sedang', 'Kelembapan tinggi terkontrol wajib dipertahankan selama transit.', NOW(), NOW()),
(8, 'Carnivorous', 'carnivorous', 'sulit', 'Kirim dalam media moss bebas mineral dan kemasan tertutup.', NOW(), NOW());

INSERT INTO `plant_analyses` (`id`, `user_id`, `category_id`, `researcher_name`, `common_name`, `scientific_name`, `category`, `origin_region`, `research_date`, `care_difficulty`, `shipping_resilience`, `exchange_rate_idr`, `local_price_min_idr`, `local_price_max_idr`, `global_price_min_usd`, `global_price_max_usd`, `estimated_logistics_idr`, `estimated_margin_pct`, `estimated_net_profit_idr`, `primary_marketplace`, `google_trends_score`, `trend_direction`, `monthly_search_volume`, `keyword_competition`, `local_stock_status`, `viability_score`, `recommendation`, `workflow_status`, `is_watchlisted`, `summary_analysis`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 'Nadia Kusuma', 'Anthurium Papillilaminum Hybrid', 'Anthurium papillilaminum x luxurians', 'Anthurium', 'Bogor, Jawa Barat', '2026-12-14', 'sedang', 'high', 16000, 380000, 520000, 95.00, 145.00, 165000, 67.97, 1305000, 'Palmstreet', 84, 'surging', 14800, 'low', 'scarce', 91, 'strong_buy', 'approved', 1, 'Kombinasi margin bersih >65% dengan kompetisi keyword yang masih rendah menjadikan kultivar ini kandidat ekspor prioritas kuartal ini.', NOW(), NOW()),
(2, 2, 1, 'Dimas Pratama', 'Monstera Burle Marx Flame', 'Monstera sp. Burle Marx Flame', 'Aroid', 'Batu, Jawa Timur', '2026-12-13', 'mudah', 'high', 16000, 240000, 320000, 58.00, 82.00, 140000, 62.50, 700000, 'Etsy', 78, 'growing', 22400, 'medium', 'moderate', 75, 'strong_buy', 'approved', 1, 'Sangat layak untuk volume menengah dengan fokus pada spesimen berfenestrasi yang memiliki nilai jual 2x lipat dari ukuran bibit.', NOW(), NOW()),
(3, 3, 4, 'Rina Sari', 'Hoya Undulata Borneo Silver', 'Hoya undulata (Silver Splash)', 'Hoya', 'Pontianak, Kalimantan Barat', '2026-12-12', 'sulit', 'medium', 16000, 190000, 280000, 65.00, 95.00, 135000, 71.09, 910000, 'Etsy', 69, 'growing', 6400, 'low', 'endemic_rare', 86, 'strong_buy', 'reviewed', 1, 'Potensi margin tinggi dan kompetisi sangat rendah, tetapi memerlukan SOP karantina dan pengiriman khusus.', NOW(), NOW()),
(4, 1, 2, 'Nadia Kusuma', 'Monstera Adansonii Mint Variegata', 'Monstera adansonii var. mint', 'Variegata', 'Depok, Jawa Barat', '2026-12-08', 'sedang', 'medium', 16000, 280000, 390000, 75.00, 110.00, 140000, 67.91, 1005000, 'PlantStory', 81, 'surging', 13600, 'low', 'scarce', 86, 'strong_buy', 'approved', 1, 'Permintaan pasar kolektor meningkat tajam dengan margin atraktif. Layak masuk lini unggulan Q4.', NOW(), NOW());

INSERT INTO `analysis_notes` (`id`, `plant_analysis_id`, `user_id`, `author_name`, `note_type`, `body`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Nadia Kusuma', 'approval', 'Skor kelayakan di atas ambang batas prioritas. Siapkan 15-20 unit indukan terseleksi untuk batch uji coba minggu depan.', NOW(), NOW());

INSERT INTO `sourcing_batches` (`id`, `plant_analysis_id`, `user_id`, `batch_code`, `supplier_name`, `target_qty`, `agreed_unit_cost_idr`, `status`, `target_ship_date`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 'FM-2026-01', 'Greenhouse Mitra Bogor, Jawa Barat', 20, 380000, 'ready_export', '2026-12-22', NOW(), NOW()),
(2, 2, 3, 'FM-2026-02', 'Greenhouse Mitra Batu, Jawa Timur', 20, 240000, 'quarantine', '2026-12-24', NOW(), NOW());

SET FOREIGN_KEY_CHECKS = 1;
