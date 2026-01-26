<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `logdel_akd_kelas_kuliah` (
  `id_kelas` int NOT NULL,
  `id_tawar` int NOT NULL,
  `nama_kelas` varchar(10) NOT NULL,
  `hari` varchar(6) DEFAULT NULL,
  `jam_ke` int DEFAULT NULL,
  `jam_mulai` time DEFAULT NULL,
  `jam_selesai` time DEFAULT NULL,
  `kode_ruang` varchar(12) DEFAULT NULL,
  `kapasitas_ruang` int DEFAULT NULL,
  `jumlah_peserta` int DEFAULT '0',
  `kode_dosen` varchar(6) DEFAULT NULL,
  `kode_dosen2` varchar(6) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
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
        Schema::dropIfExists('logdel_akd_kelas_kuliah');
    }
};
