<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_heregistrasi` (
  `id_heregistrasi` int NOT NULL AUTO_INCREMENT,
  `id_bayar` int NOT NULL,
  `nim` varchar(15) DEFAULT NULL,
  `tahun` year NOT NULL,
  `semester` int NOT NULL,
  `tanggal_heregistrasi` datetime NOT NULL,
  `kode_jenis_her` int NOT NULL,
  `status_her` int NOT NULL COMMENT 'bisa KRS atau tidak, 0=tidak 1=ya',
  `krs` tinyint NOT NULL DEFAULT '0',
  `name_created` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_updated` varchar(100) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_heregistrasi`),
  KEY `nim` (`nim`,`tahun`,`semester`),
  KEY `her` (`tahun`,`semester`,`nim`,`id_bayar`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_heregistrasi');
    }
};
