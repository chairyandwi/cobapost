<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_predikat_nilai_huruf` (
  `nilai_huruf_akhir` varchar(5) NOT NULL,
  `mutu` varchar(5) NOT NULL DEFAULT '',
  `predikat` varchar(20) NOT NULL,
  PRIMARY KEY (`nilai_huruf_akhir`),
  KEY `idx_predikat_huruf` (`nilai_huruf_akhir`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_predikat_nilai_huruf');
    }
};
