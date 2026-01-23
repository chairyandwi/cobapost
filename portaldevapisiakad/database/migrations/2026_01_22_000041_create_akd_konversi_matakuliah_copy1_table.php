<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_konversi_matakuliah_copy1` (
  `id_konversi` int NOT NULL AUTO_INCREMENT,
  `id_matakuliah_lama` int NOT NULL DEFAULT '0',
  `id_matakuliah_baru` int NOT NULL,
  `name_created` varchar(100) DEFAULT NULL,
  `at_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_updated` varchar(100) DEFAULT NULL,
  `up_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_konversi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_konversi_matakuliah_copy1');
    }
};
