<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_matakuliah` (
  `id_matakuliah` int NOT NULL AUTO_INCREMENT,
  `tahun_kurikulum` varchar(20) NOT NULL,
  `kode_matakuliah` varchar(20) NOT NULL,
  `nama_matakuliah` varchar(100) NOT NULL,
  `nama_matakuliah_inggris` varchar(100) DEFAULT NULL,
  `sks_matakuliah` tinyint NOT NULL,
  `smt_matakuliah` tinyint NOT NULL,
  `kode_sifat_matakuliah` varchar(1) DEFAULT NULL,
  `kode_jenis_matakuliah` varchar(1) DEFAULT NULL,
  `kode_program_studi` varchar(5) NOT NULL,
  `kode_program_studi_penyelenggara` varchar(5) DEFAULT NULL,
  `kode_fakultas` varchar(5) DEFAULT NULL,
  `dosen_pengampu` varchar(15) DEFAULT NULL,
  `kode_bayar` tinyint DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  `min_sks` int DEFAULT NULL,
  `bobot_nilai` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id_matakuliah`),
  KEY `id_matakuliah` (`id_matakuliah`),
  KEY `tahun_kurikulum` (`tahun_kurikulum`),
  KEY `kode_matakuliah` (`kode_matakuliah`),
  KEY `kode_program_studi` (`kode_program_studi`),
  KEY `kode_program_studi_penyelenggara` (`kode_program_studi_penyelenggara`),
  KEY `kode_fakultas` (`kode_fakultas`),
  KEY `dosen_pengampu` (`dosen_pengampu`),
  KEY `idx_mk_id` (`id_matakuliah`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_matakuliah');
    }
};
