<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `adm_camaba` (
  `id_camaba` int NOT NULL AUTO_INCREMENT,
  `no_pendaftaran` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `nik` varchar(25) DEFAULT NULL,
  `nisn` varchar(30) DEFAULT NULL,
  `tahun` year DEFAULT NULL,
  `semester` varchar(1) DEFAULT NULL,
  `gelombang_kegiatan_pmb` varchar(10) DEFAULT NULL,
  `kode_jalur_pmb` varchar(1) DEFAULT NULL,
  `kode_detail_jalur` varchar(20) DEFAULT NULL,
  `kode_program_pendidikan` varchar(10) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `kode_program_studi` varchar(10) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `kode_fakultas` int DEFAULT NULL,
  `tanggal_pendaftaran` date DEFAULT NULL,
  `tanggal_diterima` date DEFAULT NULL,
  `status_diterima` varchar(1) DEFAULT NULL,
  `nama_camaba` varchar(50) DEFAULT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` varchar(1) DEFAULT NULL,
  `kode_agama` varchar(1) DEFAULT NULL,
  `kode_kewarganegaraan` varchar(1) DEFAULT NULL,
  `alamat_asal` varchar(255) DEFAULT NULL,
  `rt` varchar(5) DEFAULT NULL,
  `rw` varchar(5) DEFAULT NULL,
  `kode_kecamatan` varchar(5) DEFAULT NULL,
  `kode_kabupaten` varchar(5) DEFAULT NULL,
  `kode_provinsi` varchar(5) DEFAULT NULL,
  `kode_pos` varchar(10) DEFAULT NULL,
  `telp` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `pendidikan_terakhir` varchar(200) DEFAULT NULL,
  `alamat_slta` text,
  `jurusan_slta` varchar(45) DEFAULT NULL,
  `no_ijazah_slta` varchar(25) DEFAULT NULL,
  `tahun_ijazah_slta` varchar(10) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `trash` int DEFAULT '0',
  `status_keu` int DEFAULT '0',
  `jenis_bayar` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  `kode_status_nikah` varchar(20) DEFAULT NULL,
  `nama_sekolah` varchar(255) DEFAULT NULL,
  `is_offline` int DEFAULT NULL,
  `status_validasi` int DEFAULT NULL,
  `status_pembayaran` int DEFAULT NULL,
  PRIMARY KEY (`id_camaba`),
  UNIQUE KEY `no_pendaftaran` (`no_pendaftaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('adm_camaba');
    }
};
