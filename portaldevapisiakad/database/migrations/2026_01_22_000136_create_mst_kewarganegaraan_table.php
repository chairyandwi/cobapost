<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `mst_kewarganegaraan` (
  `kode_kewarganegaraan` varchar(1) NOT NULL,
  `nama_kewarganegaraan` varchar(25) NOT NULL,
  PRIMARY KEY (`kode_kewarganegaraan`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('mst_kewarganegaraan');
    }
};
