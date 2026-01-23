<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `keu_responpaybni` (
  `trx_id` varchar(30) DEFAULT NULL,
  `virtual_account` varchar(16) DEFAULT NULL,
  `trx_amount` int DEFAULT NULL,
  `payment_amount` int DEFAULT NULL,
  `cumulative_payment_amount` int DEFAULT NULL,
  `payment_ntb` varchar(20) DEFAULT NULL,
  `datetime_payment` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('keu_responpaybni');
    }
};
