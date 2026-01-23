<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `temp_data_mhs_nilai_convert` (
  `id_nilai` varchar(1000) DEFAULT NULL,
  `nim` varchar(1000) DEFAULT NULL,
  `nama` varchar(1000) DEFAULT NULL,
  `tugas` varchar(1000) DEFAULT NULL,
  `uts` varchar(1000) DEFAULT NULL,
  `uas` varchar(1000) DEFAULT NULL,
  `kehadiran` varchar(1000) DEFAULT NULL,
  `nilai` varchar(1000) DEFAULT NULL,
  `grade` varchar(1000) DEFAULT NULL,
  `matkul` varchar(1000) DEFAULT NULL,
  `kode` varchar(1000) DEFAULT NULL,
  `kelas` varchar(1000) DEFAULT NULL,
  `sks` varchar(1000) DEFAULT NULL,
  `prodi` varchar(1000) DEFAULT NULL,
  `semester` varchar(1000) DEFAULT NULL,
  `tahun` varchar(1000) DEFAULT NULL,
  `kode_prodi` varchar(100) DEFAULT NULL,
  `id_makul` varchar(1000) DEFAULT NULL,
  `id_penawaran` varchar(1000) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('temp_data_mhs_nilai_convert');
    }
};
