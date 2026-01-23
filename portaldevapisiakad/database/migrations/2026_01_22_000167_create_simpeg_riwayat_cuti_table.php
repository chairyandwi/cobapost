<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `simpeg_riwayat_cuti` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `id_pegawai` int NOT NULL,
  `jenis_cuti` varchar(150) DEFAULT NULL,
  `nomor_surat_cuti` varchar(150) DEFAULT NULL,
  `tanggal_surat_cuti` date DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `keterangan` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='InnoDB free: 14336 kB';
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('simpeg_riwayat_cuti');
    }
};
