<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_berita_acara_ujian` (
  `id_ba_ujian` int NOT NULL AUTO_INCREMENT,
  `id_kelas` int DEFAULT NULL,
  `tgl_ujian` date DEFAULT NULL,
  `jenis_ujian` enum('uts','uas') DEFAULT NULL,
  `jam_mulai` varchar(10) DEFAULT NULL,
  `jam_selesai` varchar(10) DEFAULT NULL,
  `jml_mhs` int DEFAULT NULL,
  `jml_hadir` int DEFAULT NULL,
  `nim_tidak_hadir` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_ba_ujian`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_berita_acara_ujian');
    }
};
