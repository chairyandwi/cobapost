<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `simpeg_ref_suamiistri` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `id_pegawai` int NOT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `pekerjaan` varchar(40) DEFAULT NULL,
  `id_pendidikan` int DEFAULT NULL,
  `hubungan` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='InnoDB free: 14336 kB';
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('simpeg_ref_suamiistri');
    }
};
