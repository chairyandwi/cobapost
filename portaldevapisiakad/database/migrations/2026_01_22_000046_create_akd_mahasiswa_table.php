<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `akd_mahasiswa` (
  `id_mhs` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) DEFAULT NULL,
  `no_pendaftaran` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `tgl_registrasi` date NOT NULL,
  `tahun_angkatan` year NOT NULL,
  `semester` int NOT NULL,
  `kode_jalur_pmb` varchar(2) DEFAULT NULL,
  `kode_program_pendidikan` varchar(2) DEFAULT NULL,
  `kode_program_studi` varchar(5) DEFAULT NULL,
  `kode_fakultas` int DEFAULT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `nama_mahasiswa` varchar(100) DEFAULT NULL,
  `alamat_asal` varchar(200) DEFAULT NULL,
  `kode_agama` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `status_nikah` varchar(2) DEFAULT NULL,
  `jenis_kelamin` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `tahun_kurikulum` varchar(20) DEFAULT NULL,
  `foto` text,
  `status_mhs` varchar(2) DEFAULT NULL,
  `password_ortu` varchar(32) DEFAULT NULL,
  `password_mhs` varchar(32) DEFAULT NULL,
  `model_pembayaran` varchar(2) DEFAULT NULL,
  `dispensasi` int DEFAULT '0',
  `status_wali` int NOT NULL DEFAULT '0',
  `trash` int DEFAULT '0',
  `lulus` int DEFAULT '0' COMMENT '0:aktif;1:Lulus;2:Mengajukan pengunduran diri;3:dikeluarkan,4:Putus Studi,5:Meninggal dunia,6:Mutasi;',
  `import_alumni` int DEFAULT '0',
  `beasiswa` int DEFAULT '0',
  `id_dosen_wali` int DEFAULT NULL,
  `jenis_pembayaran` varchar(100) DEFAULT NULL,
  `jenis_pembayaran_keu` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_mhs`),
  UNIQUE KEY `nim` (`nim`),
  UNIQUE KEY `no_pendaftaran` (`no_pendaftaran`),
  KEY `id_mhs` (`id_mhs`),
  KEY `tahun_angkatan` (`tahun_angkatan`),
  KEY `kode_program_studi` (`kode_program_studi`),
  KEY `kode_fakultas` (`kode_fakultas`),
  KEY `tahun_kurikulum` (`tahun_kurikulum`),
  KEY `idx_mahasiswa_prodi_lulus_nim` (`kode_program_studi`,`lulus`,`nim`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('akd_mahasiswa');
    }
};
