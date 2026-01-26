<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_rpl_mahasiswa` (
  `id_rpl` int NOT NULL AUTO_INCREMENT,
  `no_pendaftaran` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `id_matakuliah` varchar(15) DEFAULT NULL,
  `nilai` varchar(5) DEFAULT NULL,
  `nilai_uts` varchar(10) DEFAULT NULL,
  `id_matakuliah_konv` varchar(15) DEFAULT NULL,
  `nama_matakuliah_konv` text,
  `sks_konv` int DEFAULT NULL,
  `nilai_konv` varchar(5) DEFAULT NULL,
  `status_matkul` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_rpl`),
  KEY `id_matakuliah` (`id_matakuliah`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_rpl_mahasiswa');
    }
};
