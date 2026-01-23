<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_dosen` (
  `no_register` int NOT NULL AUTO_INCREMENT,
  `nik` varchar(25) DEFAULT NULL,
  `nidn` varchar(15) DEFAULT NULL,
  `nama` varchar(37) DEFAULT NULL,
  `tempat_lahir` varchar(25) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` varchar(200) DEFAULT NULL,
  `kode_kecamtan` varchar(4) DEFAULT NULL,
  `kode_kabupaten` varchar(4) DEFAULT NULL,
  `kode_provinsi` varchar(4) DEFAULT NULL,
  `jenis_kelamin` varchar(1) DEFAULT NULL,
  `kode_agama` varchar(1) DEFAULT NULL,
  `status_perkawinan` varchar(5) DEFAULT NULL,
  `kode_prodi` int DEFAULT NULL,
  `tlp` varchar(15) DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `gelar_depan` varchar(20) DEFAULT NULL,
  `gelar_belakang` varchar(20) DEFAULT NULL,
  `foto` text,
  `pass_dosen` varchar(32) DEFAULT NULL,
  PRIMARY KEY (`no_register`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_dosen');
    }
};
