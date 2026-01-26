<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_pengajuan_ujian` (
  `id_ujian` int NOT NULL AUTO_INCREMENT,
  `id_tawar` int DEFAULT NULL,
  `keterangan` varchar(100) DEFAULT NULL,
  `soal_ujian` text,
  `ujian` varchar(5) DEFAULT NULL,
  `hari` varchar(20) DEFAULT NULL,
  `kode_ruang` varchar(10) DEFAULT NULL,
  `tgl_ujian` date DEFAULT NULL,
  `jam_mulai` varchar(10) DEFAULT NULL,
  `jam_selesai` varchar(10) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `named_created` varchar(100) DEFAULT NULL,
  `named_updated` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_ujian`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_pengajuan_ujian');
    }
};
