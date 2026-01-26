<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_penomoran_dokumen` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_yudisium` int DEFAULT NULL,
  `nim` varchar(20) DEFAULT NULL,
  `no_sk_yudisium` varchar(100) DEFAULT NULL,
  `tgl_sk_yudisium` date DEFAULT NULL,
  `no_ijazah` varchar(100) DEFAULT NULL,
  `tgl_ijazah` date DEFAULT NULL,
  `no_transkrip` varchar(100) DEFAULT NULL,
  `tgl_tanskrip` date DEFAULT NULL,
  `no_ijazah_nasional` varchar(100) DEFAULT NULL,
  `tgl_pengambilan_ijazah` date DEFAULT NULL,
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
        Schema::dropIfExists('akd_penomoran_dokumen');
    }
};
