<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_draft_transkrip_ijazah` (
  `nim` varchar(20) NOT NULL,
  `catatan_ijazah` text,
  `catatan_transkrip` text,
  `respon_admin_ijazah` text,
  `respon_admin_transkrip` text,
  `status_draft` varchar(10) DEFAULT '''revisi''',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status_ijazah` varchar(255) DEFAULT NULL,
  `status_transkrip` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`nim`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_draft_transkrip_ijazah');
    }
};
