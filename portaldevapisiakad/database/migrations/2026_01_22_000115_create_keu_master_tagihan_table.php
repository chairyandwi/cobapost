<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `keu_master_tagihan` (
  `nim` varchar(15) NOT NULL,
  `jenis` varchar(100) DEFAULT NULL,
  `spp_tetap` int DEFAULT '0',
  `spp_var` int DEFAULT '0',
  `daftar` int DEFAULT '0',
  `heregistrasi` int DEFAULT '0',
  `kemahasiswaan` int DEFAULT '0',
  `konversi` int DEFAULT '0',
  `act` int DEFAULT '0',
  `toefl` int DEFAULT '0',
  `bnsp` int DEFAULT '0',
  `spa` int DEFAULT '0',
  `spp_var20231` int DEFAULT '0',
  `no_va_bni` varchar(30) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`nim`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('keu_master_tagihan');
    }
};
