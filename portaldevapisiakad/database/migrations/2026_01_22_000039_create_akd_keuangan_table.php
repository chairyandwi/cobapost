<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_keuangan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_komponen` int DEFAULT NULL,
  `tahun` year DEFAULT NULL,
  `semester` int DEFAULT NULL,
  `dtime` datetime DEFAULT NULL,
  `tgl_acc` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_keuangan');
    }
};
