<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `elearning_kuis_randomization` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kuis_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `ordered_soal_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `opsi_per_soal` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `elearning_kuis_randomization_kuis_id_user_id_unique` (`kuis_id`,`user_id`),
  CONSTRAINT `elearning_kuis_randomization_kuis_id_foreign` FOREIGN KEY (`kuis_id`) REFERENCES `elearning_kuis` (`id`) ON DELETE CASCADE,
  CONSTRAINT `elearning_kuis_randomization_chk_1` CHECK (json_valid(`ordered_soal_ids`)),
  CONSTRAINT `elearning_kuis_randomization_chk_2` CHECK (json_valid(`opsi_per_soal`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('elearning_kuis_randomization');
    }
};
