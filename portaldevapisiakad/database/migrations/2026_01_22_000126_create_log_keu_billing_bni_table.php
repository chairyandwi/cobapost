<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `log_keu_billing_bni` (
  `trx_id` varchar(30) NOT NULL,
  `billing_type` varchar(2) NOT NULL,
  `trx_amount` int NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_email` varchar(50) DEFAULT NULL,
  `customer_phone` varchar(20) DEFAULT NULL,
  `virtual_account` varchar(20) NOT NULL,
  `datetime_expired` datetime NOT NULL,
  `type` varchar(2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`trx_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('log_keu_billing_bni');
    }
};
