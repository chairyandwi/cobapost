<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `elearning_jawaban_kuis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kuis_id` bigint unsigned NOT NULL,
  `nim` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jawaban` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `is_submitted` tinyint(1) NOT NULL DEFAULT '0',
  `submitted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `elearning_jawaban_kuis_user_id_foreign` (`nim`),
  KEY `idx_jawaban_kuis_kuis_user_submitted` (`kuis_id`,`nim`,`is_submitted`),
  CONSTRAINT `elearning_jawaban_kuis_kuis_id_foreign` FOREIGN KEY (`kuis_id`) REFERENCES `elearning_kuis` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('elearning_jawaban_kuis');
    }
};
