<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_detail_pembayaran` (
  `id_detail_pembayaran` int NOT NULL AUTO_INCREMENT,
  `id_bayar` int DEFAULT NULL,
  `id_komponen` varchar(11) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `sks` int DEFAULT NULL,
  `biaya` varchar(15) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `angsuran` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `total_biaya` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `deupdate` datetime DEFAULT NULL,
  `tgl_lunas` datetime DEFAULT NULL,
  PRIMARY KEY (`id_detail_pembayaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_detail_pembayaran');
    }
};
