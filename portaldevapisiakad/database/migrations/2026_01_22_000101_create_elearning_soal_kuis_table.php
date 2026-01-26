<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `elearning_soal_kuis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kuis_id` bigint unsigned NOT NULL,
  `pertanyaan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `pilihan` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `jawaban_benar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pilihan_ganda',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `elearning_soal_kuis_kuis_id_foreign` (`kuis_id`),
  CONSTRAINT `elearning_soal_kuis_kuis_id_foreign` FOREIGN KEY (`kuis_id`) REFERENCES `elearning_kuis` (`id`) ON DELETE CASCADE,
  CONSTRAINT `elearning_soal_kuis_chk_1` CHECK (json_valid(`pilihan`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('elearning_soal_kuis');
    }
};
