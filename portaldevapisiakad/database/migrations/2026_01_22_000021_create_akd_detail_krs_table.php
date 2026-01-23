<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_detail_krs` (
  `id_detail_krs` int NOT NULL AUTO_INCREMENT,
  `id_krs` int NOT NULL,
  `id_kelas` int NOT NULL,
  `nilai_akhir_huruf` varchar(5) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `nilai_akhir_angka` float DEFAULT NULL,
  `nilai_uts` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `nilai_tugas` varchar(5) DEFAULT NULL,
  `nilai_uas` varchar(5) DEFAULT NULL,
  `dtime_krs` datetime DEFAULT NULL,
  `dtime_update` datetime DEFAULT NULL,
  `name_created` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_detail_krs`) USING BTREE,
  KEY `id_detail_krs` (`id_detail_krs`,`id_krs`,`id_kelas`) USING BTREE,
  KEY `id_krs` (`id_krs`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 ROW_FORMAT=DYNAMIC;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_detail_krs');
    }
};
