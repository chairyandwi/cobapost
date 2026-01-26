<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_dosen_wali` (
  `id_wali` int NOT NULL AUTO_INCREMENT,
  `tahun` varchar(4) NOT NULL,
  `semester` varchar(1) NOT NULL,
  `no_register` varchar(15) NOT NULL,
  `nim` varchar(20) NOT NULL,
  PRIMARY KEY (`id_wali`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_dosen_wali');
    }
};
