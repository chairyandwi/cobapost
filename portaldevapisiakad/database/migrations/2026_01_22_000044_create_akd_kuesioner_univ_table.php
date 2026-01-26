<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_kuesioner_univ` (
  `id_kuesioner` int NOT NULL AUTO_INCREMENT,
  `id_herregistrasi` varchar(20) DEFAULT NULL,
  `nim` varchar(15) DEFAULT NULL,
  `id_pertanyaan` int DEFAULT NULL,
  `nilai` int DEFAULT NULL,
  `tgl_penilaian` date DEFAULT NULL,
  `created_name` varchar(100) DEFAULT NULL,
  `updated_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_kuesioner`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_kuesioner_univ');
    }
};
