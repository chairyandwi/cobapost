<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_penawaran_matakuliah` (
  `id_tawar` int NOT NULL AUTO_INCREMENT,
  `tahun` year NOT NULL,
  `semester` int NOT NULL DEFAULT '0',
  `id_matakuliah` int NOT NULL,
  `tahun_kurikulum` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `sks_matakuliah` tinyint(1) DEFAULT NULL,
  `smt_matakuliah` tinyint(1) DEFAULT NULL,
  `kode_program_studi` varchar(5) DEFAULT NULL,
  `kode_dosen` int DEFAULT NULL,
  `kode_dosen2` int DEFAULT NULL,
  `nilai_excel` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_tawar`),
  KEY `id_tawar` (`id_tawar`),
  KEY `tahun` (`tahun`),
  KEY `id_matakuliah` (`id_matakuliah`),
  KEY `semester` (`semester`),
  KEY `tahun_kurikulum` (`tahun_kurikulum`),
  KEY `kode_program_studi` (`kode_program_studi`),
  KEY `kode_dosen` (`kode_dosen`),
  KEY `sks_matakuliah` (`sks_matakuliah`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_penawaran_matakuliah');
    }
};
