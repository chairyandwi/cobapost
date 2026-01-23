<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `elearning_tugas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `pertemuan_id` bigint unsigned DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `file_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_extension` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_size` bigint DEFAULT NULL,
  `allowed_file_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `max_file_size` int NOT NULL DEFAULT '2048',
  `is_visible` tinyint(1) NOT NULL DEFAULT '1',
  `deadline` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_kelas` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `elearning_tugas_user_id_foreign` (`user_id`),
  KEY `idx_tugas_pertemuan_visible` (`pertemuan_id`,`is_visible`),
  KEY `idx_tugas_course_visible` (`is_visible`),
  KEY `idx_tugas_deadline` (`deadline`),
  KEY `elearning_tugas_id_kelas_index` (`id_kelas`),
  CONSTRAINT `elearning_tugas_pertemuan_id_foreign` FOREIGN KEY (`pertemuan_id`) REFERENCES `elearning_pertemuan` (`id`) ON DELETE SET NULL,
  CONSTRAINT `elearning_tugas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `elearning_users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('elearning_tugas');
    }
};
