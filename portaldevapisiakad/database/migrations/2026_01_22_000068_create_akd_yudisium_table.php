<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_yudisium` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_yudisium` int DEFAULT NULL,
  `nim` varchar(20) DEFAULT NULL,
  `status_mhs` varchar(20) DEFAULT NULL,
  `no_sk_yudisium` varchar(100) DEFAULT NULL,
  `no_ijazah` varchar(100) DEFAULT NULL,
  `smt_mhs` int DEFAULT NULL,
  `sks_total` int DEFAULT NULL,
  `ipk_mhs` varchar(5) DEFAULT NULL,
  `predikat_lulus` varchar(20) DEFAULT NULL,
  `name_created` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_updated` varchar(100) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_yudisium');
    }
};
