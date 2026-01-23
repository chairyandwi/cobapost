<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_periode_yudisium` (
  `id_yudisium` int NOT NULL AUTO_INCREMENT,
  `id_mreg` int DEFAULT NULL,
  `tgl_yudisium` date DEFAULT NULL,
  `awal_pendaftaran` date DEFAULT NULL,
  `akhir_pendaftaran` date DEFAULT NULL,
  `tgl_wisuda` date DEFAULT NULL,
  `name_created` varchar(100) DEFAULT NULL,
  `at_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_updated` varchar(100) DEFAULT NULL,
  `up_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_yudisium`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_periode_yudisium');
    }
};
