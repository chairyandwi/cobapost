<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_jenis_heregistrasi` (
  `kode_jenis_her` varchar(2) NOT NULL,
  `nama_jenis_her` varchar(30) NOT NULL,
  PRIMARY KEY (`kode_jenis_her`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_jenis_heregistrasi');
    }
};
