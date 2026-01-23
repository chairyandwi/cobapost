<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_kelas_kuliah` (
  `id_kelas` int NOT NULL AUTO_INCREMENT,
  `id_tawar` int NOT NULL,
  `nama_kelas` varchar(10) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `hari` varchar(6) DEFAULT NULL,
  `jam_ke` int DEFAULT NULL,
  `jam_mulai` time DEFAULT NULL,
  `jam_selesai` time DEFAULT NULL,
  `kode_ruang` varchar(12) DEFAULT NULL,
  `kapasitas_ruang` int DEFAULT NULL,
  `jumlah_peserta` int DEFAULT '0',
  `kode_dosen` varchar(6) DEFAULT NULL,
  `kode_dosen2` varchar(6) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_kelas`),
  KEY `id_kelas` (`id_kelas`),
  KEY `id_tawar` (`id_tawar`),
  KEY `kode_ruang` (`kode_ruang`),
  KEY `kode_dosen` (`kode_dosen`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_kelas_kuliah');
    }
};
