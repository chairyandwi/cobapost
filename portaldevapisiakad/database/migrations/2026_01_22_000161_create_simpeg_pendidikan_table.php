<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `simpeg_pendidikan` (
  `kode_pendidikan` int NOT NULL AUTO_INCREMENT,
  `nik` varchar(25) DEFAULT NULL,
  `kode_jenjang_pendidikan` varchar(6) DEFAULT NULL,
  `tanggal_ijazah` date DEFAULT NULL,
  `nomor_ijazah` varchar(40) DEFAULT NULL,
  `gelar` varchar(10) DEFAULT NULL,
  `kode_bidang_ilmu` varchar(10) NOT NULL,
  `nama_lembaga` varchar(50) DEFAULT NULL,
  `tahun_ijazah` varchar(4) DEFAULT NULL,
  PRIMARY KEY (`kode_pendidikan`),
  UNIQUE KEY `pendidikan_peg` (`nik`,`kode_jenjang_pendidikan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('simpeg_pendidikan');
    }
};
