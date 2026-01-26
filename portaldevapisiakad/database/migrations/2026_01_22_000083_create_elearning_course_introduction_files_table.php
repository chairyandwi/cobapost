<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `elearning_course_introduction_files` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `introduction_id` bigint unsigned NOT NULL,
  `id_kelas` bigint unsigned DEFAULT NULL,
  `file_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `original_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `elearning_course_introduction_files_introduction_id_foreign` (`introduction_id`),
  KEY `elearning_course_introduction_files_id_kelas_index` (`id_kelas`),
  CONSTRAINT `elearning_course_introduction_files_introduction_id_foreign` FOREIGN KEY (`introduction_id`) REFERENCES `elearning_course_introductions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('elearning_course_introduction_files');
    }
};
