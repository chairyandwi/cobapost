<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_kurikulum` (
  `id_kurikulum` int NOT NULL AUTO_INCREMENT,
  `tahun_kurikulum` varchar(50) DEFAULT NULL,
  `kode_prodi` varchar(11) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `date` date DEFAULT NULL,
  `name_created` varchar(100) DEFAULT NULL,
  `at_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_updated` varchar(100) DEFAULT NULL,
  `up_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `trash` int DEFAULT '0',
  PRIMARY KEY (`id_kurikulum`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_kurikulum');
    }
};
