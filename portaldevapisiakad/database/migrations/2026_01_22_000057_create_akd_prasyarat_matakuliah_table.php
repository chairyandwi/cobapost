<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_prasyarat_matakuliah` (
  `id_prasyarat` int NOT NULL AUTO_INCREMENT,
  `id_matakuliah` int NOT NULL DEFAULT '0',
  `id_matakuliah_prasyarat` int NOT NULL,
  `name_created` varchar(100) DEFAULT NULL,
  `at_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_updated` varchar(100) DEFAULT NULL,
  `up_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_prasyarat`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_prasyarat_matakuliah');
    }
};
