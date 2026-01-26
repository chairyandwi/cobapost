<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `pmb_detail_jalur_cek` (
  `id` int NOT NULL,
  `kode_jalur_pmb` varchar(8) NOT NULL,
  `kode_detail_jalur` varchar(8) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_jalur` varchar(100) NOT NULL,
  `tahun` year DEFAULT NULL,
  `semester` varchar(1) DEFAULT NULL,
  `jenjang` varchar(2) DEFAULT NULL,
  `sistem_kuliah` bigint unsigned DEFAULT NULL,
  `gelombang` bigint unsigned DEFAULT NULL,
  `jenis_jalur_umum` enum('Reguler','RPL','Beasiswa','Karyawan','Lainnya') NOT NULL DEFAULT 'Lainnya',
  `deskripsi` varchar(255) DEFAULT NULL,
  `persyaratan` varchar(255) DEFAULT NULL,
  `biaya_pendaftaran` decimal(10,2) DEFAULT '0.00',
  `biaya_sks_rekognisi` decimal(10,2) DEFAULT NULL COMMENT 'Biaya rekognisi per SKS untuk jalur RPL',
  `jadwal_seleksi` date DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `status` tinyint DEFAULT '1' COMMENT '1=Aktif, 0=Tidak Aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('pmb_detail_jalur_cek');
    }
};
