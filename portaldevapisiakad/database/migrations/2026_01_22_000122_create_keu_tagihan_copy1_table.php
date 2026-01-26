<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `keu_tagihan_copy1` (
  `id_tagihan` int NOT NULL AUTO_INCREMENT,
  `no_va` varchar(50) DEFAULT NULL,
  `kode_biling` varchar(30) DEFAULT NULL,
  `nim` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `tahun` int DEFAULT NULL,
  `semester` int DEFAULT NULL,
  `nama_biaya` varchar(100) DEFAULT NULL,
  `biaya` int DEFAULT NULL,
  `cicilan` int DEFAULT '1',
  `keterangan` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `status` int DEFAULT '0' COMMENT '0:belum lunas;1:sudah lunas;',
  `tanggal_dispen` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_tagihan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('keu_tagihan_copy1');
    }
};
