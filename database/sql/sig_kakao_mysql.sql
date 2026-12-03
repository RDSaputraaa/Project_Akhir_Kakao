-- ============================================================================
-- Skema Database WebGIS Kakao Provinsi Lampung (MySQL / MariaDB - Laragon)
-- Untuk PostgreSQL (Neon/Render), gunakan sig_kakao_schema.sql
-- Data awal tersedia di sig_kakao_data.sql atau melalui:
--   php artisan migrate --force && php artisan db:seed --force
-- ============================================================================

CREATE TABLE IF NOT EXISTS `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `email_verified_at` TIMESTAMP NULL,
    `password` VARCHAR(255) NOT NULL,
    `is_admin` TINYINT(1) NOT NULL DEFAULT 0,
    `remember_token` VARCHAR(100) NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cocoa_locations` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `program` VARCHAR(20) NOT NULL,
    `kabupaten` VARCHAR(255) NOT NULL,
    `kecamatan` VARCHAR(255) NOT NULL,
    `desa` VARCHAR(255) NOT NULL,
    `nama_poktan` VARCHAR(255) NOT NULL,
    `luas_lahan_ha` DECIMAL(14, 3) NOT NULL,
    `jumlah_benih_batang` INT UNSIGNED NULL,
    `varietas_benih` VARCHAR(255) NULL,
    `hok` DECIMAL(14, 3) NULL,
    `latitude` DECIMAL(10, 7) NULL,
    `longitude` DECIMAL(10, 7) NULL,
    `koordinat_sumber` VARCHAR(255) NULL,
    `catatan_koordinat` TEXT NULL,
    `perlu_verifikasi` TINYINT(1) NOT NULL DEFAULT 0,
    `sumber_dokumen` VARCHAR(255) NULL,
    `source_key` VARCHAR(255) NULL UNIQUE,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    INDEX `idx_cocoa_locations_kab_prog` (`kabupaten`, `program`),
    INDEX `idx_cocoa_locations_kec_desa` (`kecamatan`, `desa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cocoa_location_imports` (
    `source` VARCHAR(255) PRIMARY KEY,
    `imported_at` TIMESTAMP NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `kecamatan_climate_indices` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `kode_kabupaten` VARCHAR(20) NOT NULL,
    `kode_kecamatan` VARCHAR(20) NOT NULL,
    `kabupaten` VARCHAR(255) NOT NULL,
    `kecamatan` VARCHAR(255) NOT NULL,
    `periode` VARCHAR(20) NOT NULL,
    `ndvi` DECIMAL(8, 4) NULL,
    `chirps` DECIMAL(10, 2) NULL,
    `sumber_data` VARCHAR(255) NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    UNIQUE KEY `uq_kecamatan_periode` (`kode_kecamatan`, `periode`),
    INDEX `idx_climate_kode_kab` (`kode_kabupaten`),
    INDEX `idx_climate_periode` (`periode`),
    INDEX `idx_climate_kab_periode` (`kabupaten`, `periode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
