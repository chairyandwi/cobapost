<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_berita_acara` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_kelas` int DEFAULT NULL,
  `tgl` date DEFAULT NULL,
  `pertemuan_ke` int DEFAULT NULL,
  `materi_makul` varchar(150) DEFAULT NULL,
  `peserta_hadir` int DEFAULT NULL,
  `jam_mulai` varchar(10) DEFAULT NULL,
  `jam_selesai` varchar(10) DEFAULT NULL,
  `id_rps_matkul` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_berita_acara');
    }
};
