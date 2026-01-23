<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_program_studi` (
  `id_program_studi` int NOT NULL AUTO_INCREMENT,
  `kode_program_studi` varchar(10) DEFAULT NULL,
  `kode_prodi_forlab` varchar(10) DEFAULT NULL,
  `kode_fakultas` varchar(10) DEFAULT NULL,
  `pimpinan_prodi` varchar(10) DEFAULT NULL,
  `nama_program_studi` varchar(50) NOT NULL,
  `nama_program_studi_en` varchar(100) DEFAULT NULL,
  `keterangan` varchar(100) DEFAULT NULL,
  `gelar` varchar(20) DEFAULT NULL,
  `gelar_en` varchar(100) DEFAULT NULL,
  `no_akreditasi` varchar(100) DEFAULT NULL,
  `name_created` varchar(100) DEFAULT NULL,
  `at_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_updated` varchar(100) DEFAULT NULL,
  `up_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `kode_jenjang_pendidikan` varchar(10) DEFAULT NULL,
  `ttd_kaprodi` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_program_studi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_program_studi');
    }
};
