<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `alumni_data` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) NOT NULL,
  `angkatan` varchar(10) DEFAULT NULL,
  `tahun_masuk` varchar(4) DEFAULT NULL,
  `tahun_lulus` varchar(4) NOT NULL,
  `id_fakultas` varchar(30) DEFAULT NULL,
  `id_prodi` varchar(30) DEFAULT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `nama_lengkap` varchar(80) DEFAULT NULL,
  `nama_panggilan` varchar(40) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `id_agama` int DEFAULT NULL,
  `id_status_nikah` int DEFAULT NULL,
  `jenis_kelamin` varchar(10) DEFAULT NULL,
  `foto` varchar(100) DEFAULT NULL,
  `hp` varchar(32) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `bb` varchar(20) DEFAULT NULL,
  `facebook` varchar(100) DEFAULT NULL,
  `twitter` varchar(100) DEFAULT NULL,
  `instagram` varchar(100) DEFAULT NULL,
  `warga` varchar(4) NOT NULL DEFAULT '0',
  `pekerjaan` varchar(50) DEFAULT '0',
  `bahasa` varchar(40) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('alumni_data');
    }
};
