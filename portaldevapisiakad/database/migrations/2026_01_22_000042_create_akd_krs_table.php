<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_krs` (
  `id_krs` int NOT NULL AUTO_INCREMENT,
  `id_heregistrasi` int NOT NULL,
  `batas_sks` int DEFAULT '0',
  `sks_nilai` int DEFAULT '0' COMMENT 'sks yang nilainya sudah keluar',
  `ip_semester` float DEFAULT '0' COMMENT 'ip semester dari nilai keluar saja',
  `sks_ambil` int DEFAULT '0' COMMENT 'total sks kontrak',
  `sks_bayar` int DEFAULT '0' COMMENT 'sks yang harus dibayarkan',
  `ip_kumulatif` float DEFAULT '0',
  `sks_kumulatif` int DEFAULT '0',
  `waktu_krs` datetime DEFAULT NULL,
  `name_created` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_updated` varchar(100) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_krs`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_krs');
    }
};
