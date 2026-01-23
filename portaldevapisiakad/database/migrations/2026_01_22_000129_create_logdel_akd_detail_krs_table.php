<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `logdel_akd_detail_krs` (
  `id_detail_krs` int NOT NULL,
  `id_krs` int NOT NULL,
  `id_kelas` int NOT NULL,
  `nilai_akhir_huruf` varchar(5) DEFAULT NULL,
  `nilai_akhir_angka` float DEFAULT NULL,
  `nilai_uts` varchar(10) DEFAULT NULL,
  `dtime_krs` datetime DEFAULT NULL,
  `dtime_update` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY `id_detail_krs` (`id_detail_krs`,`id_krs`,`id_kelas`),
  KEY `id_krs` (`id_krs`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('logdel_akd_detail_krs');
    }
};
