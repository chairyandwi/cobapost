<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `tbl1` (
  `nim` varchar(20) NOT NULL,
  `ket` varchar(100) DEFAULT NULL,
  `angsuran1` int DEFAULT NULL,
  `angsuran2` int DEFAULT NULL,
  `angsuran3` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl1');
    }
};
