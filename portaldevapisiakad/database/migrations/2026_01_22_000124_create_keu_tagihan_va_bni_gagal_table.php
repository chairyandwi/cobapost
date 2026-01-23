<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `keu_tagihan_va_bni_gagal` (
  `kode_biling` varchar(30) NOT NULL,
  `nim` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `nama_biaya` varchar(100) DEFAULT NULL,
  `biaya` int DEFAULT NULL,
  `keterangan` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `status` int DEFAULT '0' COMMENT '0:belum lunas;1:sudah lunas;',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`kode_biling`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('keu_tagihan_va_bni_gagal');
    }
};
