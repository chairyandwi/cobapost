<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_rps_matakuliah` (
  `id_rps` int NOT NULL AUTO_INCREMENT,
  `id_matakuliah` int DEFAULT NULL,
  `pertemuan` varchar(20) DEFAULT NULL,
  `deskripsi` text,
  `name_created` varchar(50) DEFAULT NULL,
  `name_updated` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_rps`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_rps_matakuliah');
    }
};
