<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `adm_camaba_cek` (
  `id_camaba` int NOT NULL,
  `no_pendaftaran` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nik` varchar(25) DEFAULT NULL,
  `nisn` varchar(30) DEFAULT NULL,
  `tahun` year DEFAULT NULL,
  `semester` varchar(1) DEFAULT NULL,
  `gelombang_kegiatan_pmb` varchar(12) DEFAULT NULL,
  `kode_jalur_pmb` varchar(8) DEFAULT NULL,
  `kode_detail_jalur` varchar(8) DEFAULT NULL,
  `kode_program_pendidikan` varchar(6) DEFAULT NULL,
  `kode_program_studi` varchar(5) DEFAULT NULL,
  `kode_fakultas` int DEFAULT NULL,
  `tanggal_pendaftaran` date DEFAULT NULL,
  `tanggal_diterima` date DEFAULT NULL,
  `status_diterima` varchar(1) DEFAULT NULL,
  `nama_camaba` varchar(50) DEFAULT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` varchar(1) DEFAULT NULL,
  `kode_agama` varchar(1) DEFAULT NULL,
  `kode_kewarganegaraan` varchar(3) DEFAULT NULL,
  `kode_status_nikah` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `alamat_asal` varchar(255) DEFAULT NULL,
  `rt` varchar(5) DEFAULT NULL,
  `rw` varchar(5) DEFAULT NULL,
  `kode_kecamatan` varchar(5) DEFAULT NULL,
  `kode_kabupaten` varchar(5) DEFAULT NULL,
  `kode_provinsi` varchar(5) DEFAULT NULL,
  `kode_pos` varchar(10) DEFAULT NULL,
  `telp` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `nama_sekolah` varchar(255) DEFAULT NULL,
  `pendidikan_terakhir` varchar(200) DEFAULT NULL,
  `alamat_slta` text,
  `jurusan_slta` varchar(45) DEFAULT NULL,
  `no_ijazah_slta` varchar(25) DEFAULT NULL,
  `tahun_ijazah_slta` varchar(10) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `trash` int DEFAULT '0',
  `is_offline` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0=Daftar Online (Mandiri), 1=Daftar Offline (Melalui Admin)',
  `status_keu` int DEFAULT '0',
  `jenis_bayar` varchar(50) DEFAULT NULL,
  `status_validasi` tinyint(1) DEFAULT '0' COMMENT '0=belum bayar, 1=lunas',
  `status_pembayaran` tinyint(1) DEFAULT '0' COMMENT '0=belum bayar, 1=lunas',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('adm_camaba_cek');
    }
};
