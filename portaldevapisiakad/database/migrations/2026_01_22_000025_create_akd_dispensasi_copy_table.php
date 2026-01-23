<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_dispensasi_copy` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(25) DEFAULT NULL,
  `tahun` varchar(4) DEFAULT NULL,
  `semester` varchar(1) DEFAULT NULL,
  `jenis` varchar(10) DEFAULT NULL,
  `dtime` datetime DEFAULT NULL,
  `petugas` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_dispensasi_copy');
    }
};
