<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_sifat_matakuliah` (
  `kode_sifat_matakuliah` varchar(1) NOT NULL,
  `nama_sifat_matakuliah` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`kode_sifat_matakuliah`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_sifat_matakuliah');
    }
};
