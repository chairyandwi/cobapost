<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `elearning_jawaban_kuis_detail` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `jawaban_kuis_id` bigint unsigned NOT NULL,
  `soal_kuis_id` bigint unsigned NOT NULL,
  `jawaban_mahasiswa` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `score` double DEFAULT NULL,
  `is_correct` tinyint(1) DEFAULT NULL,
  `answered_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `jawaban_soal_unique` (`jawaban_kuis_id`,`soal_kuis_id`),
  KEY `elearning_jawaban_kuis_detail_soal_kuis_id_foreign` (`soal_kuis_id`),
  CONSTRAINT `elearning_jawaban_kuis_detail_jawaban_kuis_id_foreign` FOREIGN KEY (`jawaban_kuis_id`) REFERENCES `elearning_jawaban_kuis` (`id`) ON DELETE CASCADE,
  CONSTRAINT `elearning_jawaban_kuis_detail_soal_kuis_id_foreign` FOREIGN KEY (`soal_kuis_id`) REFERENCES `elearning_soal_kuis` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('elearning_jawaban_kuis_detail');
    }
};
