<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `simpeg_riwayat_pangkat` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `id_pegawai` int NOT NULL,
  `pangkat` varchar(70) DEFAULT NULL,
  `id_golongan` int DEFAULT NULL,
  `jenis_pangkat` varchar(100) DEFAULT NULL,
  `tmt` date DEFAULT NULL,
  `tanggal_sk` date DEFAULT NULL,
  `pejabat_sk` varchar(50) DEFAULT NULL,
  `nomor_sk` varchar(50) DEFAULT NULL,
  `status` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='InnoDB free: 14336 kB';
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('simpeg_riwayat_pangkat');
    }
};
