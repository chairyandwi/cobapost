<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `elearning_kuis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `pertemuan_id` bigint unsigned DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `instruksi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `durasi_menit` int NOT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT '1',
  `is_published` tinyint(1) NOT NULL DEFAULT '0',
  `attempt_limit` int unsigned DEFAULT NULL,
  `scoring_method` enum('terakhir','tertinggi','rata-rata') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'terakhir',
  `show_result_after_submit` tinyint(1) NOT NULL DEFAULT '0',
  `randomize_soal` tinyint(1) NOT NULL DEFAULT '0',
  `randomize_opsi` tinyint(1) NOT NULL DEFAULT '0',
  `access_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `force_submit_on_timeout` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_kelas` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `elearning_kuis_user_id_foreign` (`user_id`),
  KEY `idx_kuis_pertemuan_visible` (`pertemuan_id`,`is_visible`),
  KEY `idx_kuis_start_time` (`start_time`),
  KEY `idx_kuis_end_time` (`end_time`),
  KEY `elearning_kuis_id_kelas_index` (`id_kelas`),
  CONSTRAINT `elearning_kuis_pertemuan_id_foreign` FOREIGN KEY (`pertemuan_id`) REFERENCES `elearning_pertemuan` (`id`) ON DELETE SET NULL,
  CONSTRAINT `elearning_kuis_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `elearning_users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('elearning_kuis');
    }
};
