<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `mst_agama` (
  `kode_agama` varchar(1) NOT NULL,
  `nama_agama` varchar(20) NOT NULL,
  PRIMARY KEY (`kode_agama`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('mst_agama');
    }
};
