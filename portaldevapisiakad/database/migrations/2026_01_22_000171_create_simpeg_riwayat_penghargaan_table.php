<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `simpeg_riwayat_penghargaan` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `id_pegawai` int NOT NULL,
  `penghargaan` varchar(150) DEFAULT NULL,
  `instansi` varchar(150) DEFAULT NULL,
  `tahun` varchar(4) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='InnoDB free: 14336 kB';
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('simpeg_riwayat_penghargaan');
    }
};
