<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_mbkm_mahasiswa` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) DEFAULT NULL,
  `keterangan_kegiatan` text,
  `tahun_akademik` int DEFAULT NULL,
  `semester` int DEFAULT NULL,
  `tgl_input` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `berkas_kegiatan` text,
  `id_pembimbing` int DEFAULT NULL,
  `status_validasi_doswal` varchar(100) DEFAULT NULL,
  `trash` int DEFAULT '0',
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  `at_created` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `at_updated` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_mbkm_mahasiswa');
    }
};
