<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_program_pendidikan` (
  `kode_program_pendidikan` varchar(1) NOT NULL,
  `nama_program_pendidikan` varchar(20) NOT NULL,
  `keterangan` varchar(100) DEFAULT NULL,
  `status` varchar(5) NOT NULL,
  PRIMARY KEY (`kode_program_pendidikan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_program_pendidikan');
    }
};
