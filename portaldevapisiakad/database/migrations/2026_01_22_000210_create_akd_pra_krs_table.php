<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_pra_krs` (
  `id_pra_krs` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) NOT NULL,
  `id_tawar` int NOT NULL,
  `tahun` year NOT NULL,
  `semester` int NOT NULL,
  `kode_program_studi` varchar(5) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pra_krs`),
  UNIQUE KEY `uniq_pra_krs` (`nim`,`id_tawar`,`tahun`,`semester`),
  KEY `idx_pra_krs_tawar` (`id_tawar`),
  KEY `idx_pra_krs_nim` (`nim`),
  KEY `idx_pra_krs_tahun_semester` (`tahun`,`semester`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_pra_krs');
    }
};
