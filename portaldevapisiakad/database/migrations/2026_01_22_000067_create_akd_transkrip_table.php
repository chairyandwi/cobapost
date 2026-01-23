<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_transkrip` (
  `id_transkrip` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(30) DEFAULT NULL,
  `id_matakuliah` varchar(15) DEFAULT NULL,
  `tahun_kurikulum` varchar(10) DEFAULT NULL,
  `nilai` varchar(5) DEFAULT NULL,
  `nilai_uts` varchar(10) DEFAULT NULL,
  `status_matkul` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_transkrip`),
  KEY `id_matakuliah` (`id_matakuliah`),
  KEY `idx_transkrip_nim_matkul` (`nim`,`id_matakuliah`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_transkrip');
    }
};
