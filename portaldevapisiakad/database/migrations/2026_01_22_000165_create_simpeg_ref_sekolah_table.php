<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `simpeg_ref_sekolah` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `id_pegawai` int NOT NULL,
  `tingkat` varchar(20) DEFAULT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `lokasi` varchar(200) DEFAULT NULL,
  `jurusan` varchar(30) DEFAULT NULL,
  `tanggal_ijazah` date DEFAULT NULL,
  `nomor_ijazah` varchar(100) DEFAULT NULL,
  `nama_kepala` varchar(40) DEFAULT NULL,
  `status` varchar(6) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='InnoDB free: 14336 kB';
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('simpeg_ref_sekolah');
    }
};
