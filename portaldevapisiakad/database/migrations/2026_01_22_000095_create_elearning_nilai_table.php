<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `elearning_nilai` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pertemuan_id` bigint unsigned DEFAULT NULL,
  `tugas_mahasiswa_id` bigint unsigned DEFAULT NULL,
  `jawaban_kuis_id` bigint unsigned DEFAULT NULL,
  `nilai` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status_penilaian` enum('selesai','menunggu') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'selesai',
  `is_final` tinyint(1) NOT NULL DEFAULT '0',
  `total_score` double DEFAULT NULL,
  `id_kelas` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `elearning_nilai_pertemuan_id_foreign` (`pertemuan_id`),
  KEY `elearning_nilai_tugas_mahasiswa_id_foreign` (`tugas_mahasiswa_id`),
  KEY `elearning_nilai_jawaban_kuis_id_foreign` (`jawaban_kuis_id`),
  KEY `elearning_nilai_id_kelas_index` (`id_kelas`),
  CONSTRAINT `elearning_nilai_jawaban_kuis_id_foreign` FOREIGN KEY (`jawaban_kuis_id`) REFERENCES `elearning_jawaban_kuis` (`id`) ON DELETE CASCADE,
  CONSTRAINT `elearning_nilai_pertemuan_id_foreign` FOREIGN KEY (`pertemuan_id`) REFERENCES `elearning_pertemuan` (`id`) ON DELETE SET NULL,
  CONSTRAINT `elearning_nilai_tugas_mahasiswa_id_foreign` FOREIGN KEY (`tugas_mahasiswa_id`) REFERENCES `elearning_tugas_mahasiswa` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('elearning_nilai');
    }
};
