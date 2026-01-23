<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `mst_penghasilan` (
  `penghasilan_id` int NOT NULL,
  `penghasilan_min` char(12) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `penghasilan_max` char(12) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `penghasilan_nama` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  PRIMARY KEY (`penghasilan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('mst_penghasilan');
    }
};
