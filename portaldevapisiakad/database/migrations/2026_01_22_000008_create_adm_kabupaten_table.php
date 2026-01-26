<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `adm_kabupaten` (
  `id_kab` int NOT NULL AUTO_INCREMENT,
  `kode_kabupaten` varchar(5) DEFAULT NULL,
  `nama_kabupaten` varchar(255) NOT NULL,
  `kd_provinsi` varchar(5) DEFAULT NULL,
  `trash_kab` int NOT NULL,
  PRIMARY KEY (`id_kab`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('adm_kabupaten');
    }
};
