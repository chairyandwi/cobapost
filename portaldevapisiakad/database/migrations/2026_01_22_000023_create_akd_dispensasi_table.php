<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_dispensasi` (
  `nim` varchar(25) NOT NULL,
  `tahun` varchar(4) NOT NULL,
  `semester` varchar(1) NOT NULL,
  `jenis` varchar(10) NOT NULL,
  `dtime` datetime DEFAULT NULL,
  `petugas` varchar(10) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`nim`,`tahun`,`semester`,`jenis`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_dispensasi');
    }
};
