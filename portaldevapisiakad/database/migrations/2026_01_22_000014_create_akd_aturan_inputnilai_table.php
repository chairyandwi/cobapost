<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_aturan_inputnilai` (
  `id` int NOT NULL AUTO_INCREMENT,
  `aturan` varchar(100) DEFAULT NULL,
  `tgl_bataswaktu` date DEFAULT NULL,
  `status` int DEFAULT NULL,
  `created_named` varchar(100) DEFAULT NULL,
  `updated_named` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_aturan_inputnilai');
    }
};
