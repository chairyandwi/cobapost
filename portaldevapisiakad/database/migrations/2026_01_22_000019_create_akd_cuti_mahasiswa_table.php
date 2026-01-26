<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_cuti_mahasiswa` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) DEFAULT NULL,
  `alasan_cuti` text CHARACTER SET latin1 COLLATE latin1_swedish_ci,
  `tahun_akademik` int DEFAULT NULL,
  `semester` int DEFAULT NULL,
  `tgl_input` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `berkas_kegiatan1` text CHARACTER SET latin1 COLLATE latin1_swedish_ci,
  `berkas_kegiatan2` text,
  `berkas_kegiatan3` text,
  `pertanyaan1` varchar(10) DEFAULT NULL,
  `pertanyaan2` varchar(10) DEFAULT NULL,
  `pertanyaan3` varchar(10) DEFAULT NULL,
  `status_dekanat` varchar(10) DEFAULT NULL,
  `status_keuangan` varchar(10) DEFAULT NULL,
  `status_perpustakaan` varchar(10) DEFAULT NULL,
  `status_akademik` varchar(10) DEFAULT NULL,
  `status_wakilrektor` varchar(10) DEFAULT NULL,
  `status_validasi` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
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
        Schema::dropIfExists('akd_cuti_mahasiswa');
    }
};
