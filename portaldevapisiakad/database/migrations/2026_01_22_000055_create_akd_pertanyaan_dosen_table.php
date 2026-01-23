<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_pertanyaan_dosen` (
  `id_pertanyaan` int NOT NULL AUTO_INCREMENT,
  `pertanyaan_dosen` text,
  `created_name` varchar(100) DEFAULT NULL,
  `updated_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `trash` int DEFAULT NULL,
  `aktif` int DEFAULT '1',
  PRIMARY KEY (`id_pertanyaan`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_pertanyaan_dosen');
    }
};
