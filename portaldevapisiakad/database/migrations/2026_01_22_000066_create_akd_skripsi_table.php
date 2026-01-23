<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_skripsi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) DEFAULT NULL,
  `judul` text,
  `pembimbing1` int DEFAULT NULL,
  `pembimbing2` int DEFAULT NULL,
  `tahun_akademik` int DEFAULT NULL,
  `semester` int DEFAULT NULL,
  `status_skripsi` varchar(100) DEFAULT NULL,
  `tgl_input` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status_validasi_pembimbing` varchar(100) DEFAULT NULL,
  `berkas_skripsi` text,
  `penguji1` int DEFAULT NULL,
  `penguji2` int DEFAULT NULL,
  `penguji3` int DEFAULT NULL,
  `nilai_skripsi` varchar(5) DEFAULT NULL,
  `name_created` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_updated` varchar(100) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_skripsi');
    }
};
