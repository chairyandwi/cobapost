/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `2023genap`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `2023genap` (
  `id_prodi` varchar(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_program_studi` varchar(22) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_semester` int NOT NULL,
  `nama_semester` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_matkul` varchar(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_mata_kuliah` varchar(11) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_mata_kuliah` varchar(66) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sks_mata_kuliah` decimal(4,2) NOT NULL,
  `id_kelas_kuliah` varchar(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kelas_kuliah` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_registrasi_mahasiswa` varchar(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_mahasiswa` varchar(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nim` varchar(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_mahasiswa` varchar(38) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jurusan` varchar(22) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `angkatan` int NOT NULL,
  `nilai_angka` decimal(8,4) DEFAULT NULL,
  `nilai_indeks` float DEFAULT NULL,
  `nilai_huruf` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_matakuliah` int DEFAULT NULL,
  `id_krs` int DEFAULT NULL,
  `id_kelas` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `2024ganjil`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `2024ganjil` (
  `id_prodi` varchar(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_program_studi` varchar(22) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_semester` int NOT NULL,
  `nama_semester` varchar(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_matkul` varchar(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_mata_kuliah` varchar(11) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_mata_kuliah` varchar(66) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sks_mata_kuliah` decimal(4,2) NOT NULL,
  `id_kelas_kuliah` varchar(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kelas_kuliah` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_registrasi_mahasiswa` varchar(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_mahasiswa` varchar(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nim` varchar(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_mahasiswa` varchar(41) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jurusan` varchar(22) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `angkatan` int NOT NULL,
  `nilai_angka` decimal(8,4) DEFAULT NULL,
  `nilai_indeks` float DEFAULT NULL,
  `nilai_huruf` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_matakuliah` int DEFAULT NULL,
  `id_krs` int DEFAULT NULL,
  `id_kelas` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `2024genap`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `2024genap` (
  `id_prodi` varchar(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_program_studi` varchar(22) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_semester` int NOT NULL,
  `nama_semester` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_matkul` varchar(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_mata_kuliah` varchar(11) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_mata_kuliah` varchar(75) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sks_mata_kuliah` decimal(4,2) NOT NULL,
  `id_kelas_kuliah` varchar(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kelas_kuliah` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_registrasi_mahasiswa` varchar(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_mahasiswa` varchar(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nim` varchar(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_mahasiswa` varchar(38) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jurusan` varchar(22) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `angkatan` int NOT NULL,
  `nilai_angka` decimal(8,4) DEFAULT NULL,
  `nilai_indeks` float DEFAULT NULL,
  `nilai_huruf` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_matakuliah` int DEFAULT NULL,
  `id_krs` int DEFAULT NULL,
  `id_kelas` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `adm_camaba`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `adm_camaba` (
  `id_camaba` int NOT NULL AUTO_INCREMENT,
  `no_pendaftaran` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `nik` varchar(25) DEFAULT NULL,
  `nisn` varchar(30) DEFAULT NULL,
  `tahun` year DEFAULT NULL,
  `semester` varchar(1) DEFAULT NULL,
  `gelombang_kegiatan_pmb` varchar(10) DEFAULT NULL,
  `kode_jalur_pmb` varchar(1) DEFAULT NULL,
  `kode_detail_jalur` varchar(20) DEFAULT NULL,
  `kode_program_pendidikan` varchar(10) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `kode_program_studi` varchar(10) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `kode_fakultas` int DEFAULT NULL,
  `tanggal_pendaftaran` date DEFAULT NULL,
  `tanggal_diterima` date DEFAULT NULL,
  `status_diterima` varchar(1) DEFAULT NULL,
  `nama_camaba` varchar(50) DEFAULT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` varchar(1) DEFAULT NULL,
  `kode_agama` varchar(1) DEFAULT NULL,
  `kode_kewarganegaraan` varchar(1) DEFAULT NULL,
  `alamat_asal` varchar(255) DEFAULT NULL,
  `rt` varchar(5) DEFAULT NULL,
  `rw` varchar(5) DEFAULT NULL,
  `kode_kecamatan` varchar(5) DEFAULT NULL,
  `kode_kabupaten` varchar(5) DEFAULT NULL,
  `kode_provinsi` varchar(5) DEFAULT NULL,
  `kode_pos` varchar(10) DEFAULT NULL,
  `telp` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `pendidikan_terakhir` varchar(200) DEFAULT NULL,
  `alamat_slta` text,
  `jurusan_slta` varchar(45) DEFAULT NULL,
  `no_ijazah_slta` varchar(25) DEFAULT NULL,
  `tahun_ijazah_slta` varchar(10) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `trash` int DEFAULT '0',
  `status_keu` int DEFAULT '0',
  `jenis_bayar` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  `kode_status_nikah` varchar(20) DEFAULT NULL,
  `nama_sekolah` varchar(255) DEFAULT NULL,
  `is_offline` int DEFAULT NULL,
  `status_validasi` int DEFAULT NULL,
  `status_pembayaran` int DEFAULT NULL,
  PRIMARY KEY (`id_camaba`),
  UNIQUE KEY `no_pendaftaran` (`no_pendaftaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `adm_camaba_cek`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `adm_camaba_cek` (
  `id_camaba` int NOT NULL,
  `no_pendaftaran` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nik` varchar(25) DEFAULT NULL,
  `nisn` varchar(30) DEFAULT NULL,
  `tahun` year DEFAULT NULL,
  `semester` varchar(1) DEFAULT NULL,
  `gelombang_kegiatan_pmb` varchar(12) DEFAULT NULL,
  `kode_jalur_pmb` varchar(8) DEFAULT NULL,
  `kode_detail_jalur` varchar(8) DEFAULT NULL,
  `kode_program_pendidikan` varchar(6) DEFAULT NULL,
  `kode_program_studi` varchar(5) DEFAULT NULL,
  `kode_fakultas` int DEFAULT NULL,
  `tanggal_pendaftaran` date DEFAULT NULL,
  `tanggal_diterima` date DEFAULT NULL,
  `status_diterima` varchar(1) DEFAULT NULL,
  `nama_camaba` varchar(50) DEFAULT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` varchar(1) DEFAULT NULL,
  `kode_agama` varchar(1) DEFAULT NULL,
  `kode_kewarganegaraan` varchar(3) DEFAULT NULL,
  `kode_status_nikah` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `alamat_asal` varchar(255) DEFAULT NULL,
  `rt` varchar(5) DEFAULT NULL,
  `rw` varchar(5) DEFAULT NULL,
  `kode_kecamatan` varchar(5) DEFAULT NULL,
  `kode_kabupaten` varchar(5) DEFAULT NULL,
  `kode_provinsi` varchar(5) DEFAULT NULL,
  `kode_pos` varchar(10) DEFAULT NULL,
  `telp` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `nama_sekolah` varchar(255) DEFAULT NULL,
  `pendidikan_terakhir` varchar(200) DEFAULT NULL,
  `alamat_slta` text,
  `jurusan_slta` varchar(45) DEFAULT NULL,
  `no_ijazah_slta` varchar(25) DEFAULT NULL,
  `tahun_ijazah_slta` varchar(10) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `trash` int DEFAULT '0',
  `is_offline` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0=Daftar Online (Mandiri), 1=Daftar Offline (Melalui Admin)',
  `status_keu` int DEFAULT '0',
  `jenis_bayar` varchar(50) DEFAULT NULL,
  `status_validasi` tinyint(1) DEFAULT '0' COMMENT '0=belum bayar, 1=lunas',
  `status_pembayaran` tinyint(1) DEFAULT '0' COMMENT '0=belum bayar, 1=lunas',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `adm_jalur_pmb`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `adm_jalur_pmb` (
  `kode_jalur_pmb` varchar(5) NOT NULL DEFAULT '',
  `nama_jalur` varchar(20) NOT NULL,
  `keterangan` varchar(50) NOT NULL,
  PRIMARY KEY (`kode_jalur_pmb`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `adm_kabupaten`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `adm_kabupaten` (
  `id_kab` int NOT NULL AUTO_INCREMENT,
  `kode_kabupaten` varchar(5) DEFAULT NULL,
  `nama_kabupaten` varchar(255) NOT NULL,
  `kd_provinsi` varchar(5) DEFAULT NULL,
  `trash_kab` int NOT NULL,
  PRIMARY KEY (`id_kab`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `adm_kecamatan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `adm_kecamatan` (
  `id_kec` int NOT NULL AUTO_INCREMENT,
  `kode_kecamatan` varchar(5) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `nama_kecamatan` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `kd_kabupaten` varchar(5) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `kd_provinsi` varchar(5) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `trash_kec` int NOT NULL,
  PRIMARY KEY (`id_kec`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `adm_ortu_ayah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `adm_ortu_ayah` (
  `no_pendaftaran` varchar(15) NOT NULL DEFAULT '',
  `nama` varchar(50) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `rt` varchar(5) DEFAULT NULL,
  `rw` varchar(5) DEFAULT NULL,
  `kode_kabupaten` varchar(5) DEFAULT NULL,
  `kode_propinsi` varchar(5) DEFAULT NULL,
  `kode_pos` varchar(10) DEFAULT NULL,
  `kode_agama` varchar(1) DEFAULT NULL,
  `kode_jenis_pekerjaan` varchar(1) DEFAULT NULL,
  `kode_jenjang_pendidikan` varchar(1) DEFAULT NULL,
  `kode_penghasilan` varchar(1) DEFAULT NULL,
  `telepon_ayah` varchar(15) DEFAULT NULL,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  `at_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `up_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `nik` varchar(16) DEFAULT NULL,
  PRIMARY KEY (`no_pendaftaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `adm_ortu_ibu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `adm_ortu_ibu` (
  `no_pendaftaran` varchar(15) NOT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `rt` varchar(5) DEFAULT '',
  `rw` varchar(5) DEFAULT '',
  `kode_kabupaten` varchar(5) DEFAULT NULL,
  `kode_propinsi` varchar(5) DEFAULT NULL,
  `kode_pos` varchar(10) DEFAULT NULL,
  `kode_agama` varchar(1) DEFAULT NULL,
  `kode_jenis_pekerjaan` varchar(1) DEFAULT NULL,
  `kode_jenjang_pendidikan` varchar(1) DEFAULT NULL,
  `kode_penghasilan` varchar(1) DEFAULT NULL,
  `telepon` varchar(15) DEFAULT NULL,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  `at_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `up_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `nik` varchar(16) DEFAULT NULL,
  PRIMARY KEY (`no_pendaftaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `adm_provinsi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `adm_provinsi` (
  `id_prov` int NOT NULL AUTO_INCREMENT,
  `kode_provinsi` varchar(11) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `nama_provinsi` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `trash` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  PRIMARY KEY (`id_prov`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_aktivitas_mahasiswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_aktivitas_mahasiswa` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) DEFAULT NULL,
  `keterangan_kegiatan` text,
  `tahun_akademik` int DEFAULT NULL,
  `semester` int DEFAULT NULL,
  `tgl_input` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `berkas_kegiatan` text,
  `id_pembimbing` int DEFAULT NULL,
  `status_validasi_pembimbing` varchar(50) DEFAULT NULL,
  `trash` int DEFAULT '0',
  `name_created` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `name_updated` varchar(100) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_aturan_inputnilai`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_aturan_inputnilai` (
  `id` int NOT NULL AUTO_INCREMENT,
  `aturan` varchar(100) DEFAULT NULL,
  `tgl_bataswaktu` date DEFAULT NULL,
  `status` int DEFAULT NULL,
  `created_named` varchar(100) DEFAULT NULL,
  `updated_named` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_aturan_kuesioner`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_aturan_kuesioner` (
  `id` int NOT NULL AUTO_INCREMENT,
  `aturan` varchar(100) DEFAULT NULL,
  `jenis_kuesioner` int DEFAULT NULL,
  `status` int DEFAULT NULL,
  `created_named` varchar(100) DEFAULT NULL,
  `updated_named` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_beban_sks_dosen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_beban_sks_dosen` (
  `id_pegawai` varchar(15) NOT NULL,
  `jumlah_sks` int DEFAULT NULL,
  `id_mreg` int DEFAULT NULL,
  `name_created` varchar(100) DEFAULT NULL,
  `at_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_updated` varchar(100) DEFAULT NULL,
  `up_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pegawai`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_berita_acara`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_berita_acara` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_kelas` int DEFAULT NULL,
  `tgl` date DEFAULT NULL,
  `pertemuan_ke` int DEFAULT NULL,
  `materi_makul` varchar(150) DEFAULT NULL,
  `peserta_hadir` int DEFAULT NULL,
  `jam_mulai` varchar(10) DEFAULT NULL,
  `jam_selesai` varchar(10) DEFAULT NULL,
  `id_rps_matkul` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_berita_acara_ujian`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_berita_acara_ujian` (
  `id_ba_ujian` int NOT NULL AUTO_INCREMENT,
  `id_kelas` int DEFAULT NULL,
  `tgl_ujian` date DEFAULT NULL,
  `jenis_ujian` enum('uts','uas') DEFAULT NULL,
  `jam_mulai` varchar(10) DEFAULT NULL,
  `jam_selesai` varchar(10) DEFAULT NULL,
  `jml_mhs` int DEFAULT NULL,
  `jml_hadir` int DEFAULT NULL,
  `nim_tidak_hadir` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_ba_ujian`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_cuti_mahasiswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_cuti_mahasiswa` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) DEFAULT NULL,
  `alasan_cuti` text CHARACTER SET latin1 COLLATE latin1_swedish_ci,
  `tahun_akademik` int DEFAULT NULL,
  `semester` int DEFAULT NULL,
  `tgl_input` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `berkas_kegiatan1` text CHARACTER SET latin1 COLLATE latin1_swedish_ci,
  `berkas_kegiatan2` text,
  `berkas_kegiatan3` text,
  `pertanyaan1` varchar(10) DEFAULT NULL,
  `pertanyaan2` varchar(10) DEFAULT NULL,
  `pertanyaan3` varchar(10) DEFAULT NULL,
  `status_dekanat` varchar(10) DEFAULT NULL,
  `status_keuangan` varchar(10) DEFAULT NULL,
  `status_perpustakaan` varchar(10) DEFAULT NULL,
  `status_akademik` varchar(10) DEFAULT NULL,
  `status_wakilrektor` varchar(10) DEFAULT NULL,
  `status_validasi` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `trash` int DEFAULT '0',
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  `at_created` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `at_updated` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_detail_cuti_mahasiswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_detail_cuti_mahasiswa` (
  `id_detail` int NOT NULL AUTO_INCREMENT,
  `id_cuti` int DEFAULT NULL,
  `nim` varchar(20) DEFAULT NULL,
  `alasan_cuti` text CHARACTER SET latin1 COLLATE latin1_swedish_ci,
  `tahun_akademik` int DEFAULT NULL,
  `semester` int DEFAULT NULL,
  `tgl_validasi` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `berkas_kegiatan1` text CHARACTER SET latin1 COLLATE latin1_swedish_ci,
  `berkas_kegiatan2` text,
  `berkas_kegiatan3` text,
  `status_validasi` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `trash` int DEFAULT '0',
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  `at_created` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `at_updated` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_detail`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_detail_krs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_detail_krs` (
  `id_detail_krs` int NOT NULL AUTO_INCREMENT,
  `id_krs` int NOT NULL,
  `id_kelas` int NOT NULL,
  `nilai_akhir_huruf` varchar(5) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `nilai_akhir_angka` float DEFAULT NULL,
  `nilai_uts` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `nilai_tugas` varchar(5) DEFAULT NULL,
  `nilai_uas` varchar(5) DEFAULT NULL,
  `dtime_krs` datetime DEFAULT NULL,
  `dtime_update` datetime DEFAULT NULL,
  `name_created` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_detail_krs`) USING BTREE,
  KEY `id_detail_krs` (`id_detail_krs`,`id_krs`,`id_kelas`) USING BTREE,
  KEY `id_krs` (`id_krs`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_detail_pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_detail_pembayaran` (
  `id_detail_pembayaran` int NOT NULL AUTO_INCREMENT,
  `id_bayar` int DEFAULT NULL,
  `id_komponen` varchar(11) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `sks` int DEFAULT NULL,
  `biaya` varchar(15) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `angsuran` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `total_biaya` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `deupdate` datetime DEFAULT NULL,
  `tgl_lunas` datetime DEFAULT NULL,
  PRIMARY KEY (`id_detail_pembayaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_dispensasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_dispensasi` (
  `nim` varchar(25) NOT NULL,
  `tahun` varchar(4) NOT NULL,
  `semester` varchar(1) NOT NULL,
  `jenis` varchar(10) NOT NULL,
  `dtime` datetime DEFAULT NULL,
  `petugas` varchar(10) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`nim`,`tahun`,`semester`,`jenis`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_dispensasi_backuplama`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_dispensasi_backuplama` (
  `id` int NOT NULL,
  `nim` varchar(25) DEFAULT NULL,
  `tahun` varchar(4) DEFAULT NULL,
  `semester` varchar(1) DEFAULT NULL,
  `jenis` varchar(10) DEFAULT NULL,
  `dtime` datetime DEFAULT NULL,
  `petugas` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_dispensasi_copy`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_dispensasi_copy` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(25) DEFAULT NULL,
  `tahun` varchar(4) DEFAULT NULL,
  `semester` varchar(1) DEFAULT NULL,
  `jenis` varchar(10) DEFAULT NULL,
  `dtime` datetime DEFAULT NULL,
  `petugas` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_dosen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_dosen` (
  `no_register` int NOT NULL AUTO_INCREMENT,
  `nik` varchar(25) DEFAULT NULL,
  `nidn` varchar(15) DEFAULT NULL,
  `nama` varchar(37) DEFAULT NULL,
  `tempat_lahir` varchar(25) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` varchar(200) DEFAULT NULL,
  `kode_kecamtan` varchar(4) DEFAULT NULL,
  `kode_kabupaten` varchar(4) DEFAULT NULL,
  `kode_provinsi` varchar(4) DEFAULT NULL,
  `jenis_kelamin` varchar(1) DEFAULT NULL,
  `kode_agama` varchar(1) DEFAULT NULL,
  `status_perkawinan` varchar(5) DEFAULT NULL,
  `kode_prodi` int DEFAULT NULL,
  `tlp` varchar(15) DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `gelar_depan` varchar(20) DEFAULT NULL,
  `gelar_belakang` varchar(20) DEFAULT NULL,
  `foto` text,
  `pass_dosen` varchar(32) DEFAULT NULL,
  PRIMARY KEY (`no_register`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_dosen_wali`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_dosen_wali` (
  `id_wali` int NOT NULL AUTO_INCREMENT,
  `tahun` varchar(4) NOT NULL,
  `semester` varchar(1) NOT NULL,
  `no_register` varchar(15) NOT NULL,
  `nim` varchar(20) NOT NULL,
  PRIMARY KEY (`id_wali`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_draft_transkrip_ijazah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_fakultas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_fakultas` (
  `id_fak` int NOT NULL AUTO_INCREMENT,
  `kode_fakultas` int DEFAULT NULL,
  `nama_fakultas` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `nama_fakultas_en` varchar(100) DEFAULT NULL,
  `pimpinan` varchar(10) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `kode_jenjang_pendidikan` int DEFAULT NULL,
  `plt` int DEFAULT '0',
  `trash` int DEFAULT '0',
  `name_created` varchar(100) DEFAULT NULL,
  `at_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_updated` varchar(100) DEFAULT NULL,
  `up_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_fak`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_heregistrasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_jenis_heregistrasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_jenis_heregistrasi` (
  `kode_jenis_her` varchar(2) NOT NULL,
  `nama_jenis_her` varchar(30) NOT NULL,
  PRIMARY KEY (`kode_jenis_her`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_jenjang_pendidikan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_jenjang_pendidikan` (
  `kode_jenjang_pendidikan` varchar(1) NOT NULL,
  `nama_jenjang_pendidikan` varchar(10) DEFAULT NULL,
  `keterangan` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`kode_jenjang_pendidikan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_kalender_akademik`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_kalender_akademik` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kode_kegiatan_akademik` varchar(7) NOT NULL,
  `nama_kegiatan` text,
  `tahun` varchar(4) NOT NULL,
  `semester` varchar(1) NOT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_akhir` date DEFAULT NULL,
  `keterangan` varchar(100) DEFAULT NULL,
  `background` varchar(15) DEFAULT NULL,
  `name_created` varchar(100) DEFAULT NULL,
  `at_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_updated` varchar(100) DEFAULT NULL,
  `up_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_kegiatan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_kegiatan` (
  `kode_kegiatan` int NOT NULL AUTO_INCREMENT,
  `nama_kegiatan` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `name_created` varchar(100) DEFAULT NULL,
  `at_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_updated` varchar(100) DEFAULT NULL,
  `up_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `trash` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`kode_kegiatan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_kelas_kuliah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_kelas_kuliah` (
  `id_kelas` int NOT NULL AUTO_INCREMENT,
  `id_tawar` int NOT NULL,
  `nama_kelas` varchar(10) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `hari` varchar(6) DEFAULT NULL,
  `jam_ke` int DEFAULT NULL,
  `jam_mulai` time DEFAULT NULL,
  `jam_selesai` time DEFAULT NULL,
  `kode_ruang` varchar(12) DEFAULT NULL,
  `kapasitas_ruang` int DEFAULT NULL,
  `jumlah_peserta` int DEFAULT '0',
  `kode_dosen` varchar(6) DEFAULT NULL,
  `kode_dosen2` varchar(6) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_kelas`),
  KEY `id_kelas` (`id_kelas`),
  KEY `id_tawar` (`id_tawar`),
  KEY `kode_ruang` (`kode_ruang`),
  KEY `kode_dosen` (`kode_dosen`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_kelas_kuliah-old`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_kelas_kuliah-old` (
  `id_kelas` int NOT NULL AUTO_INCREMENT,
  `id_tawar` int NOT NULL,
  `nama_kelas` varchar(10) NOT NULL,
  `hari` varchar(6) DEFAULT NULL,
  `jam_ke` int DEFAULT NULL,
  `jam_mulai` time DEFAULT NULL,
  `jam_selesai` time DEFAULT NULL,
  `kode_ruang` varchar(12) DEFAULT NULL,
  `kapasitas_ruang` int DEFAULT NULL,
  `jumlah_peserta` int DEFAULT '0',
  `kode_dosen` varchar(6) DEFAULT NULL,
  `kode_dosen2` varchar(6) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_kelas`),
  KEY `id_kelas` (`id_kelas`),
  KEY `id_tawar` (`id_tawar`),
  KEY `kode_ruang` (`kode_ruang`),
  KEY `kode_dosen` (`kode_dosen`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_kelengkapan_transkrip`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_kelengkapan_transkrip` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(15) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `no_transkrip` varchar(15) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `no_ijazah` varchar(100) DEFAULT NULL,
  `no_sk` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `status_akreditasi` varchar(55) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `tanggal_yudicium` date DEFAULT NULL,
  `tanggal_lulus` date DEFAULT NULL,
  `judul_skripsi_indo` text CHARACTER SET latin1 COLLATE latin1_swedish_ci,
  `judul_skripsi_inggris` text,
  `keterangan` varchar(2) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nim` (`nim`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_kerja_praktek`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_kerja_praktek` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) DEFAULT NULL,
  `judul` text,
  `pembimbing1` int DEFAULT NULL,
  `pembimbing2` int DEFAULT NULL,
  `tahun_akademik` int DEFAULT NULL,
  `semester` int DEFAULT NULL,
  `status_kp` varchar(100) DEFAULT NULL,
  `tgl_input` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status_validasi_pembimbing` varchar(100) DEFAULT NULL,
  `berkas_kp` text,
  `penguji1` int DEFAULT NULL,
  `penguji2` int DEFAULT NULL,
  `nilai_kp` varchar(5) DEFAULT NULL,
  `trash` int DEFAULT '0',
  `name_created` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_updated` varchar(100) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_keuangan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_keuangan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_komponen` int DEFAULT NULL,
  `tahun` year DEFAULT NULL,
  `semester` int DEFAULT NULL,
  `dtime` datetime DEFAULT NULL,
  `tgl_acc` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_konversi_matakuliah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_konversi_matakuliah` (
  `id_konversi` int NOT NULL AUTO_INCREMENT,
  `id_matakuliah_lama` int NOT NULL DEFAULT '0',
  `id_matakuliah_baru` int NOT NULL,
  `name_created` varchar(100) DEFAULT NULL,
  `at_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_updated` varchar(100) DEFAULT NULL,
  `up_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_konversi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_konversi_matakuliah_copy1`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_konversi_matakuliah_copy1` (
  `id_konversi` int NOT NULL AUTO_INCREMENT,
  `id_matakuliah_lama` int NOT NULL DEFAULT '0',
  `id_matakuliah_baru` int NOT NULL,
  `name_created` varchar(100) DEFAULT NULL,
  `at_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_updated` varchar(100) DEFAULT NULL,
  `up_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_konversi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_krs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_krs` (
  `id_krs` int NOT NULL AUTO_INCREMENT,
  `id_heregistrasi` int NOT NULL,
  `batas_sks` int DEFAULT '0',
  `sks_nilai` int DEFAULT '0' COMMENT 'sks yang nilainya sudah keluar',
  `ip_semester` float DEFAULT '0' COMMENT 'ip semester dari nilai keluar saja',
  `sks_ambil` int DEFAULT '0' COMMENT 'total sks kontrak',
  `sks_bayar` int DEFAULT '0' COMMENT 'sks yang harus dibayarkan',
  `ip_kumulatif` float DEFAULT '0',
  `sks_kumulatif` int DEFAULT '0',
  `waktu_krs` datetime DEFAULT NULL,
  `name_created` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_updated` varchar(100) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_krs`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_kuesioner_dosen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_kuesioner_dosen` (
  `id_kuesioner` int NOT NULL AUTO_INCREMENT,
  `id_penawaran_matkul` int DEFAULT NULL,
  `nim` varchar(15) DEFAULT NULL,
  `id_pertanyaan` int DEFAULT NULL,
  `nilai` int DEFAULT NULL,
  `tgl_penilaian` date DEFAULT NULL,
  `created_name` varchar(100) DEFAULT NULL,
  `updated_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_kuesioner`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_kuesioner_univ`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_kuesioner_univ` (
  `id_kuesioner` int NOT NULL AUTO_INCREMENT,
  `id_herregistrasi` varchar(20) DEFAULT NULL,
  `nim` varchar(15) DEFAULT NULL,
  `id_pertanyaan` int DEFAULT NULL,
  `nilai` int DEFAULT NULL,
  `tgl_penilaian` date DEFAULT NULL,
  `created_name` varchar(100) DEFAULT NULL,
  `updated_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_kuesioner`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_kurikulum`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_kurikulum` (
  `id_kurikulum` int NOT NULL AUTO_INCREMENT,
  `tahun_kurikulum` varchar(50) DEFAULT NULL,
  `kode_prodi` varchar(11) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `date` date DEFAULT NULL,
  `name_created` varchar(100) DEFAULT NULL,
  `at_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_updated` varchar(100) DEFAULT NULL,
  `up_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `trash` int DEFAULT '0',
  PRIMARY KEY (`id_kurikulum`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_mahasiswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_matakuliah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_matakuliah` (
  `id_matakuliah` int NOT NULL AUTO_INCREMENT,
  `tahun_kurikulum` varchar(20) NOT NULL,
  `kode_matakuliah` varchar(20) NOT NULL,
  `nama_matakuliah` varchar(100) NOT NULL,
  `nama_matakuliah_inggris` varchar(100) DEFAULT NULL,
  `sks_matakuliah` tinyint NOT NULL,
  `smt_matakuliah` tinyint NOT NULL,
  `kode_sifat_matakuliah` varchar(1) DEFAULT NULL,
  `kode_jenis_matakuliah` varchar(1) DEFAULT NULL,
  `kode_program_studi` varchar(5) NOT NULL,
  `kode_program_studi_penyelenggara` varchar(5) DEFAULT NULL,
  `kode_fakultas` varchar(5) DEFAULT NULL,
  `dosen_pengampu` varchar(15) DEFAULT NULL,
  `kode_bayar` tinyint DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  `min_sks` int DEFAULT NULL,
  `bobot_nilai` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id_matakuliah`),
  KEY `id_matakuliah` (`id_matakuliah`),
  KEY `tahun_kurikulum` (`tahun_kurikulum`),
  KEY `kode_matakuliah` (`kode_matakuliah`),
  KEY `kode_program_studi` (`kode_program_studi`),
  KEY `kode_program_studi_penyelenggara` (`kode_program_studi_penyelenggara`),
  KEY `kode_fakultas` (`kode_fakultas`),
  KEY `dosen_pengampu` (`dosen_pengampu`),
  KEY `idx_mk_id` (`id_matakuliah`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_mbkm_mahasiswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_mbkm_mahasiswa` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) DEFAULT NULL,
  `keterangan_kegiatan` text,
  `tahun_akademik` int DEFAULT NULL,
  `semester` int DEFAULT NULL,
  `tgl_input` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `berkas_kegiatan` text,
  `id_pembimbing` int DEFAULT NULL,
  `status_validasi_doswal` varchar(100) DEFAULT NULL,
  `trash` int DEFAULT '0',
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  `at_created` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `at_updated` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_mreg`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_mreg` (
  `id_mreg` int NOT NULL AUTO_INCREMENT,
  `tahun` varchar(10) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `semester` varchar(1) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `tahun_akademik` varchar(15) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `trash` int NOT NULL DEFAULT '0',
  `name_created` varchar(100) DEFAULT NULL,
  `at_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_updated` varchar(100) DEFAULT NULL,
  `up_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_mreg`),
  KEY `id_mreg` (`id_mreg`),
  KEY `tahun` (`tahun`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_pembayaran` (
  `id_bayar` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `kode_prodi` int DEFAULT NULL,
  `kode_fakultas` int DEFAULT NULL,
  `tahun` int DEFAULT NULL,
  `semester` int DEFAULT NULL,
  `id_komponen` varchar(10) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `id_detail_komponen` varchar(10) DEFAULT NULL,
  `biaya` varchar(10) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `image` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `type` varchar(15) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `size` varchar(10) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `keterangan` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `tanggal_lunas` date DEFAULT NULL,
  `dtime` datetime DEFAULT NULL,
  `lunas` int DEFAULT '0',
  PRIMARY KEY (`id_bayar`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_penawaran_matakuliah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_penawaran_matakuliah` (
  `id_tawar` int NOT NULL AUTO_INCREMENT,
  `tahun` year NOT NULL,
  `semester` int NOT NULL DEFAULT '0',
  `id_matakuliah` int NOT NULL,
  `tahun_kurikulum` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `sks_matakuliah` tinyint(1) DEFAULT NULL,
  `smt_matakuliah` tinyint(1) DEFAULT NULL,
  `kode_program_studi` varchar(5) DEFAULT NULL,
  `kode_dosen` int DEFAULT NULL,
  `kode_dosen2` int DEFAULT NULL,
  `nilai_excel` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_tawar`),
  KEY `id_tawar` (`id_tawar`),
  KEY `tahun` (`tahun`),
  KEY `id_matakuliah` (`id_matakuliah`),
  KEY `semester` (`semester`),
  KEY `tahun_kurikulum` (`tahun_kurikulum`),
  KEY `kode_program_studi` (`kode_program_studi`),
  KEY `kode_dosen` (`kode_dosen`),
  KEY `sks_matakuliah` (`sks_matakuliah`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_pengajuan_ujian`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_pengajuan_ujian` (
  `id_ujian` int NOT NULL AUTO_INCREMENT,
  `id_tawar` int DEFAULT NULL,
  `keterangan` varchar(100) DEFAULT NULL,
  `soal_ujian` text,
  `ujian` varchar(5) DEFAULT NULL,
  `hari` varchar(20) DEFAULT NULL,
  `kode_ruang` varchar(10) DEFAULT NULL,
  `tgl_ujian` date DEFAULT NULL,
  `jam_mulai` varchar(10) DEFAULT NULL,
  `jam_selesai` varchar(10) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `named_created` varchar(100) DEFAULT NULL,
  `named_updated` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_ujian`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_penomoran_dokumen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_penomoran_dokumen` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_yudisium` int DEFAULT NULL,
  `nim` varchar(20) DEFAULT NULL,
  `no_sk_yudisium` varchar(100) DEFAULT NULL,
  `tgl_sk_yudisium` date DEFAULT NULL,
  `no_ijazah` varchar(100) DEFAULT NULL,
  `tgl_ijazah` date DEFAULT NULL,
  `no_transkrip` varchar(100) DEFAULT NULL,
  `tgl_tanskrip` date DEFAULT NULL,
  `no_ijazah_nasional` varchar(100) DEFAULT NULL,
  `tgl_pengambilan_ijazah` date DEFAULT NULL,
  `name_created` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_updated` varchar(100) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_periode_yudisium`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_periode_yudisium` (
  `id_yudisium` int NOT NULL AUTO_INCREMENT,
  `id_mreg` int DEFAULT NULL,
  `tgl_yudisium` date DEFAULT NULL,
  `awal_pendaftaran` date DEFAULT NULL,
  `akhir_pendaftaran` date DEFAULT NULL,
  `tgl_wisuda` date DEFAULT NULL,
  `name_created` varchar(100) DEFAULT NULL,
  `at_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_updated` varchar(100) DEFAULT NULL,
  `up_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_yudisium`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_pertanyaan_dosen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_pertanyaan_dosen` (
  `id_pertanyaan` int NOT NULL AUTO_INCREMENT,
  `pertanyaan_dosen` text,
  `created_name` varchar(100) DEFAULT NULL,
  `updated_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `trash` int DEFAULT NULL,
  `aktif` int DEFAULT '1',
  PRIMARY KEY (`id_pertanyaan`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_pertanyaan_univ`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_pertanyaan_univ` (
  `id_pertanyaan` int NOT NULL AUTO_INCREMENT,
  `pertanyaan_univ` text,
  `created_name` varchar(100) DEFAULT NULL,
  `updated_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `trash` int DEFAULT NULL,
  `aktif` int DEFAULT '1',
  PRIMARY KEY (`id_pertanyaan`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_prasyarat_matakuliah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_prasyarat_matakuliah` (
  `id_prasyarat` int NOT NULL AUTO_INCREMENT,
  `id_matakuliah` int NOT NULL DEFAULT '0',
  `id_matakuliah_prasyarat` int NOT NULL,
  `name_created` varchar(100) DEFAULT NULL,
  `at_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_updated` varchar(100) DEFAULT NULL,
  `up_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_prasyarat`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_predikat_nilai_huruf`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_predikat_nilai_huruf` (
  `nilai_huruf_akhir` varchar(5) NOT NULL,
  `mutu` varchar(5) NOT NULL DEFAULT '',
  `predikat` varchar(20) NOT NULL,
  PRIMARY KEY (`nilai_huruf_akhir`),
  KEY `idx_predikat_huruf` (`nilai_huruf_akhir`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_predikat_nilai_huruf_copy`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_predikat_nilai_huruf_copy` (
  `nilai_huruf_akhir` varchar(2) NOT NULL,
  `mutu` varchar(5) NOT NULL DEFAULT '',
  `predikat` varchar(20) NOT NULL,
  PRIMARY KEY (`nilai_huruf_akhir`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_presensi_mhs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_presensi_mhs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_kelas` int DEFAULT NULL,
  `tgl` date DEFAULT NULL,
  `pertemuan` int DEFAULT NULL,
  `hadir` text,
  `sakit` text,
  `ijin` text,
  `alpha` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_program_pendidikan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_program_pendidikan` (
  `kode_program_pendidikan` varchar(1) NOT NULL,
  `nama_program_pendidikan` varchar(20) NOT NULL,
  `keterangan` varchar(100) DEFAULT NULL,
  `status` varchar(5) NOT NULL,
  PRIMARY KEY (`kode_program_pendidikan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_program_studi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_program_studi` (
  `id_program_studi` int NOT NULL AUTO_INCREMENT,
  `kode_program_studi` varchar(10) DEFAULT NULL,
  `kode_prodi_forlab` varchar(10) DEFAULT NULL,
  `kode_fakultas` varchar(10) DEFAULT NULL,
  `pimpinan_prodi` varchar(10) DEFAULT NULL,
  `nama_program_studi` varchar(50) NOT NULL,
  `nama_program_studi_en` varchar(100) DEFAULT NULL,
  `keterangan` varchar(100) DEFAULT NULL,
  `gelar` varchar(20) DEFAULT NULL,
  `gelar_en` varchar(100) DEFAULT NULL,
  `no_akreditasi` varchar(100) DEFAULT NULL,
  `name_created` varchar(100) DEFAULT NULL,
  `at_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_updated` varchar(100) DEFAULT NULL,
  `up_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `kode_jenjang_pendidikan` varchar(10) DEFAULT NULL,
  `ttd_kaprodi` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_program_studi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_rpl_mahasiswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_rpl_mahasiswa` (
  `id_rpl` int NOT NULL AUTO_INCREMENT,
  `no_pendaftaran` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `id_matakuliah` varchar(15) DEFAULT NULL,
  `nilai` varchar(5) DEFAULT NULL,
  `nilai_uts` varchar(10) DEFAULT NULL,
  `id_matakuliah_konv` varchar(15) DEFAULT NULL,
  `nama_matakuliah_konv` text,
  `sks_konv` int DEFAULT NULL,
  `nilai_konv` varchar(5) DEFAULT NULL,
  `status_matkul` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_rpl`),
  KEY `id_matakuliah` (`id_matakuliah`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_rps_matakuliah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_rps_matakuliah` (
  `id_rps` int NOT NULL AUTO_INCREMENT,
  `id_matakuliah` int DEFAULT NULL,
  `pertemuan` varchar(20) DEFAULT NULL,
  `deskripsi` text,
  `name_created` varchar(50) DEFAULT NULL,
  `name_updated` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_rps`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_sifat_matakuliah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_sifat_matakuliah` (
  `kode_sifat_matakuliah` varchar(1) NOT NULL,
  `nama_sifat_matakuliah` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`kode_sifat_matakuliah`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_skripsi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_skripsi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) DEFAULT NULL,
  `judul` text,
  `pembimbing1` int DEFAULT NULL,
  `pembimbing2` int DEFAULT NULL,
  `tahun_akademik` int DEFAULT NULL,
  `semester` int DEFAULT NULL,
  `status_skripsi` varchar(100) DEFAULT NULL,
  `tgl_input` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status_validasi_pembimbing` varchar(100) DEFAULT NULL,
  `berkas_skripsi` text,
  `penguji1` int DEFAULT NULL,
  `penguji2` int DEFAULT NULL,
  `penguji3` int DEFAULT NULL,
  `nilai_skripsi` varchar(5) DEFAULT NULL,
  `name_created` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_updated` varchar(100) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_transkrip`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_transkrip` (
  `id_transkrip` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(30) DEFAULT NULL,
  `id_matakuliah` varchar(15) DEFAULT NULL,
  `tahun_kurikulum` varchar(10) DEFAULT NULL,
  `nilai` varchar(5) DEFAULT NULL,
  `nilai_uts` varchar(10) DEFAULT NULL,
  `status_matkul` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_transkrip`),
  KEY `id_matakuliah` (`id_matakuliah`),
  KEY `idx_transkrip_nim_matkul` (`nim`,`id_matakuliah`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `akd_yudisium`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akd_yudisium` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_yudisium` int DEFAULT NULL,
  `nim` varchar(20) DEFAULT NULL,
  `status_mhs` varchar(20) DEFAULT NULL,
  `no_sk_yudisium` varchar(100) DEFAULT NULL,
  `no_ijazah` varchar(100) DEFAULT NULL,
  `smt_mhs` int DEFAULT NULL,
  `sks_total` int DEFAULT NULL,
  `ipk_mhs` varchar(5) DEFAULT NULL,
  `predikat_lulus` varchar(20) DEFAULT NULL,
  `name_created` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name_updated` varchar(100) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `alumni_data`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `alumni_data` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) NOT NULL,
  `angkatan` varchar(10) DEFAULT NULL,
  `tahun_masuk` varchar(4) DEFAULT NULL,
  `tahun_lulus` varchar(4) NOT NULL,
  `id_fakultas` varchar(30) DEFAULT NULL,
  `id_prodi` varchar(30) DEFAULT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `nama_lengkap` varchar(80) DEFAULT NULL,
  `nama_panggilan` varchar(40) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `id_agama` int DEFAULT NULL,
  `id_status_nikah` int DEFAULT NULL,
  `jenis_kelamin` varchar(10) DEFAULT NULL,
  `foto` varchar(100) DEFAULT NULL,
  `hp` varchar(32) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `bb` varchar(20) DEFAULT NULL,
  `facebook` varchar(100) DEFAULT NULL,
  `twitter` varchar(100) DEFAULT NULL,
  `instagram` varchar(100) DEFAULT NULL,
  `warga` varchar(4) NOT NULL DEFAULT '0',
  `pekerjaan` varchar(50) DEFAULT '0',
  `bahasa` varchar(40) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `alumni_warga`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `alumni_warga` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='InnoDB free: 14336 kB';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `arsip_kategori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `arsip_kategori` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `jenis` varchar(10) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `arsip_keluar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `arsip_keluar` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `nomor` varchar(120) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `dari` varchar(250) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `kepada` varchar(250) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `perihal` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `tanggal_input` date NOT NULL,
  `deskripsi` longtext CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `file` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `id_kategori` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `arsip_lain`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `arsip_lain` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `nomor` varchar(120) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `nama` varchar(250) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `tanggal_input` date NOT NULL,
  `deskripsi` longtext CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `file` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `id_kategori` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `arsip_masuk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `arsip_masuk` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `nomor` varchar(120) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `dari` varchar(250) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `kepada` varchar(250) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `perihal` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `tanggal_input` date NOT NULL,
  `deskripsi` longtext CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `file` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `id_kategori` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `arsip_sk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `arsip_sk` (
  `id` int NOT NULL AUTO_INCREMENT,
  `judul` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `tanggal` date NOT NULL,
  `nomor` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `tentang` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `mulai` date NOT NULL,
  `sampai` date NOT NULL,
  `deskripsi` longtext CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `file` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `id_kategori` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `aset_barang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `aset_barang` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_kode_barang` varchar(10) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `kode` varchar(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `end_kode` int DEFAULT NULL,
  `nama_barang` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `merk` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `nilai_aset` float NOT NULL,
  `id_ruang` int NOT NULL,
  `id_kondisi` int NOT NULL,
  `kondisi_lain` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `asal_perolehan` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `tahun` varchar(4) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `tanggal_input` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `aset_kode_barang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `aset_kode_barang` (
  `kode` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `nama` varchar(150) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  PRIMARY KEY (`kode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `aset_kondisi_barang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `aset_kondisi_barang` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kondisi` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `aset_ruang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `aset_ruang` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_ruang` varchar(150) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `kondisi` int NOT NULL,
  `luas` float NOT NULL,
  `keterangan` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `daemons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `daemons` (
  `Start` text NOT NULL,
  `Info` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `elearning_activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `elearning_activity_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `user_dosen_id` bigint unsigned DEFAULT NULL,
  `activity_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `activity_action` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_kelas` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_activity_user_course` (`user_id`),
  KEY `elearning_activity_logs_id_kelas_index` (`id_kelas`),
  CONSTRAINT `elearning_activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `elearning_users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `elearning_course_introduction_files`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `elearning_course_introduction_files` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `introduction_id` bigint unsigned NOT NULL,
  `id_kelas` bigint unsigned DEFAULT NULL,
  `file_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `original_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `elearning_course_introduction_files_introduction_id_foreign` (`introduction_id`),
  KEY `elearning_course_introduction_files_id_kelas_index` (`id_kelas`),
  CONSTRAINT `elearning_course_introduction_files_introduction_id_foreign` FOREIGN KEY (`introduction_id`) REFERENCES `elearning_course_introductions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `elearning_course_introductions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `elearning_course_introductions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_kelas` bigint unsigned DEFAULT NULL,
  `image_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content_html` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `file_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `elearning_course_introductions_id_kelas_unique` (`id_kelas`),
  KEY `elearning_course_introductions_id_kelas_index` (`id_kelas`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `elearning_delete_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `elearning_delete_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `file_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted_by` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `elearning_forum_comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `elearning_forum_comments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `forum_id` bigint unsigned NOT NULL,
  `user_dosen_id` bigint unsigned DEFAULT NULL,
  `mahasiswa_id` bigint unsigned DEFAULT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_pinned` tinyint(1) NOT NULL DEFAULT '0',
  `parent_id` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `elearning_forum_comments_parent_id_foreign` (`parent_id`),
  KEY `idx_forum_comments_forum_pinned_created` (`forum_id`,`is_pinned`,`created_at`),
  CONSTRAINT `elearning_forum_comments_forum_id_foreign` FOREIGN KEY (`forum_id`) REFERENCES `elearning_forums` (`id`),
  CONSTRAINT `elearning_forum_comments_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `elearning_forum_comments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `elearning_forums`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `elearning_forums` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `pertemuan_id` bigint unsigned NOT NULL,
  `user_dosen_id` bigint unsigned DEFAULT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT '1',
  `is_closed` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_kelas` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_forums_pertemuan_visible` (`pertemuan_id`,`is_visible`),
  KEY `elearning_forums_id_kelas_index` (`id_kelas`),
  CONSTRAINT `elearning_forums_pertemuan_id_foreign` FOREIGN KEY (`pertemuan_id`) REFERENCES `elearning_pertemuan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `elearning_jawaban_kuis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `elearning_jawaban_kuis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kuis_id` bigint unsigned NOT NULL,
  `nim` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jawaban` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `is_submitted` tinyint(1) NOT NULL DEFAULT '0',
  `submitted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `elearning_jawaban_kuis_user_id_foreign` (`nim`),
  KEY `idx_jawaban_kuis_kuis_user_submitted` (`kuis_id`,`nim`,`is_submitted`),
  CONSTRAINT `elearning_jawaban_kuis_kuis_id_foreign` FOREIGN KEY (`kuis_id`) REFERENCES `elearning_kuis` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `elearning_jawaban_kuis_detail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `elearning_jawaban_kuis_detail` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `jawaban_kuis_id` bigint unsigned NOT NULL,
  `soal_kuis_id` bigint unsigned NOT NULL,
  `jawaban_mahasiswa` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `score` double DEFAULT NULL,
  `is_correct` tinyint(1) DEFAULT NULL,
  `answered_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `jawaban_soal_unique` (`jawaban_kuis_id`,`soal_kuis_id`),
  KEY `elearning_jawaban_kuis_detail_soal_kuis_id_foreign` (`soal_kuis_id`),
  CONSTRAINT `elearning_jawaban_kuis_detail_jawaban_kuis_id_foreign` FOREIGN KEY (`jawaban_kuis_id`) REFERENCES `elearning_jawaban_kuis` (`id`) ON DELETE CASCADE,
  CONSTRAINT `elearning_jawaban_kuis_detail_soal_kuis_id_foreign` FOREIGN KEY (`soal_kuis_id`) REFERENCES `elearning_soal_kuis` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `elearning_kelas_banners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `elearning_kelas_banners` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_kelas` bigint unsigned NOT NULL,
  `banner_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `elearning_kelas_banners_id_kelas_unique` (`id_kelas`),
  KEY `elearning_kelas_banners_id_kelas_index` (`id_kelas`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `elearning_kuis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `elearning_kuis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `pertemuan_id` bigint unsigned DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `instruksi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `durasi_menit` int NOT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT '1',
  `is_published` tinyint(1) NOT NULL DEFAULT '0',
  `attempt_limit` int unsigned DEFAULT NULL,
  `scoring_method` enum('terakhir','tertinggi','rata-rata') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'terakhir',
  `show_result_after_submit` tinyint(1) NOT NULL DEFAULT '0',
  `randomize_soal` tinyint(1) NOT NULL DEFAULT '0',
  `randomize_opsi` tinyint(1) NOT NULL DEFAULT '0',
  `access_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `force_submit_on_timeout` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_kelas` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `elearning_kuis_user_id_foreign` (`user_id`),
  KEY `idx_kuis_pertemuan_visible` (`pertemuan_id`,`is_visible`),
  KEY `idx_kuis_start_time` (`start_time`),
  KEY `idx_kuis_end_time` (`end_time`),
  KEY `elearning_kuis_id_kelas_index` (`id_kelas`),
  CONSTRAINT `elearning_kuis_pertemuan_id_foreign` FOREIGN KEY (`pertemuan_id`) REFERENCES `elearning_pertemuan` (`id`) ON DELETE SET NULL,
  CONSTRAINT `elearning_kuis_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `elearning_users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `elearning_kuis_randomization`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `elearning_kuis_randomization` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kuis_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `ordered_soal_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `opsi_per_soal` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `elearning_kuis_randomization_kuis_id_user_id_unique` (`kuis_id`,`user_id`),
  CONSTRAINT `elearning_kuis_randomization_kuis_id_foreign` FOREIGN KEY (`kuis_id`) REFERENCES `elearning_kuis` (`id`) ON DELETE CASCADE,
  CONSTRAINT `elearning_kuis_randomization_chk_1` CHECK (json_valid(`ordered_soal_ids`)),
  CONSTRAINT `elearning_kuis_randomization_chk_2` CHECK (json_valid(`opsi_per_soal`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `elearning_material_downloads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `elearning_material_downloads` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `material_id` bigint unsigned NOT NULL,
  `downloaded_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `elearning_material_downloads_user_id_material_id_unique` (`user_id`,`material_id`),
  KEY `idx_material_downloads_material` (`material_id`),
  CONSTRAINT `elearning_material_downloads_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `elearning_materials` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `elearning_materials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `elearning_materials` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `pertemuan_id` bigint unsigned DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `file_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_extension` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_size` bigint DEFAULT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_kelas` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `elearning_materials_user_id_foreign` (`user_id`),
  KEY `idx_materials_pertemuan_visible` (`pertemuan_id`,`is_visible`),
  KEY `idx_materials_course_visible` (`is_visible`),
  KEY `elearning_materials_id_kelas_index` (`id_kelas`),
  CONSTRAINT `elearning_materials_pertemuan_id_foreign` FOREIGN KEY (`pertemuan_id`) REFERENCES `elearning_pertemuan` (`id`) ON DELETE SET NULL,
  CONSTRAINT `elearning_materials_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `elearning_users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `elearning_nilai`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `elearning_nilai` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pertemuan_id` bigint unsigned DEFAULT NULL,
  `tugas_mahasiswa_id` bigint unsigned DEFAULT NULL,
  `jawaban_kuis_id` bigint unsigned DEFAULT NULL,
  `nilai` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status_penilaian` enum('selesai','menunggu') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'selesai',
  `is_final` tinyint(1) NOT NULL DEFAULT '0',
  `total_score` double DEFAULT NULL,
  `id_kelas` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `elearning_nilai_pertemuan_id_foreign` (`pertemuan_id`),
  KEY `elearning_nilai_tugas_mahasiswa_id_foreign` (`tugas_mahasiswa_id`),
  KEY `elearning_nilai_jawaban_kuis_id_foreign` (`jawaban_kuis_id`),
  KEY `elearning_nilai_id_kelas_index` (`id_kelas`),
  CONSTRAINT `elearning_nilai_jawaban_kuis_id_foreign` FOREIGN KEY (`jawaban_kuis_id`) REFERENCES `elearning_jawaban_kuis` (`id`) ON DELETE CASCADE,
  CONSTRAINT `elearning_nilai_pertemuan_id_foreign` FOREIGN KEY (`pertemuan_id`) REFERENCES `elearning_pertemuan` (`id`) ON DELETE SET NULL,
  CONSTRAINT `elearning_nilai_tugas_mahasiswa_id_foreign` FOREIGN KEY (`tugas_mahasiswa_id`) REFERENCES `elearning_tugas_mahasiswa` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `elearning_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `elearning_notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `related_id` bigint unsigned NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_kelas` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `elearning_notifications_id_kelas_index` (`id_kelas`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `elearning_password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `elearning_password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `elearning_pertemuan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `elearning_pertemuan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `minggu` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT '1',
  `id_kelas` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `elearning_pertemuan_id_kelas_minggu_unique` (`id_kelas`,`minggu`),
  KEY `elearning_pertemuan_id_kelas_index` (`id_kelas`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `elearning_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `elearning_roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `role_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `elearning_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `elearning_sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `elearning_sessions_user_id_index` (`user_id`),
  KEY `elearning_sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `elearning_soal_kuis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `elearning_soal_kuis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kuis_id` bigint unsigned NOT NULL,
  `pertanyaan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `pilihan` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `jawaban_benar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pilihan_ganda',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `elearning_soal_kuis_kuis_id_foreign` (`kuis_id`),
  CONSTRAINT `elearning_soal_kuis_kuis_id_foreign` FOREIGN KEY (`kuis_id`) REFERENCES `elearning_kuis` (`id`) ON DELETE CASCADE,
  CONSTRAINT `elearning_soal_kuis_chk_1` CHECK (json_valid(`pilihan`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `elearning_tugas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `elearning_tugas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `pertemuan_id` bigint unsigned DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `file_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_extension` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_size` bigint DEFAULT NULL,
  `allowed_file_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `max_file_size` int NOT NULL DEFAULT '2048',
  `is_visible` tinyint(1) NOT NULL DEFAULT '1',
  `deadline` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_kelas` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `elearning_tugas_user_id_foreign` (`user_id`),
  KEY `idx_tugas_pertemuan_visible` (`pertemuan_id`,`is_visible`),
  KEY `idx_tugas_course_visible` (`is_visible`),
  KEY `idx_tugas_deadline` (`deadline`),
  KEY `elearning_tugas_id_kelas_index` (`id_kelas`),
  CONSTRAINT `elearning_tugas_pertemuan_id_foreign` FOREIGN KEY (`pertemuan_id`) REFERENCES `elearning_pertemuan` (`id`) ON DELETE SET NULL,
  CONSTRAINT `elearning_tugas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `elearning_users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `elearning_tugas_mahasiswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `elearning_tugas_mahasiswa` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tugas_id` bigint unsigned NOT NULL,
  `mahasiswa_id` bigint unsigned DEFAULT NULL,
  `file_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_extension` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_size` bigint unsigned DEFAULT NULL,
  `status_penilaian` enum('belum dinilai','sudah dinilai') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum dinilai',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `is_late` tinyint(1) NOT NULL DEFAULT '0',
  `user_id` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_tugas_mhs_tugas_user` (`tugas_id`),
  CONSTRAINT `elearning_tugas_mahasiswa_tugas_id_foreign` FOREIGN KEY (`tugas_id`) REFERENCES `elearning_tugas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `elearning_urls`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `elearning_urls` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `pertemuan_id` bigint unsigned DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_kelas` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `elearning_urls_user_id_foreign` (`user_id`),
  KEY `idx_urls_pertemuan_visible` (`pertemuan_id`,`is_visible`),
  KEY `elearning_urls_id_kelas_index` (`id_kelas`),
  CONSTRAINT `elearning_urls_pertemuan_id_foreign` FOREIGN KEY (`pertemuan_id`) REFERENCES `elearning_pertemuan` (`id`) ON DELETE SET NULL,
  CONSTRAINT `elearning_urls_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `elearning_users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `elearning_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `elearning_users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `role_id` bigint unsigned NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `google_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `elearning_users_email_unique` (`email`),
  UNIQUE KEY `elearning_users_username_unique` (`username`),
  KEY `elearning_users_role_id_foreign` (`role_id`),
  CONSTRAINT `elearning_users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `elearning_roles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `gammu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `gammu` (
  `Version` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `group_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `group_user` (
  `id_group` int NOT NULL AUTO_INCREMENT,
  `nm_module` varchar(50) NOT NULL DEFAULT '',
  PRIMARY KEY (`id_group`),
  KEY `mod` (`nm_module`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `inbox`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inbox` (
  `UpdatedInDB` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `ReceivingDateTime` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `Text` text NOT NULL,
  `SenderNumber` varchar(20) NOT NULL DEFAULT '',
  `Coding` enum('Default_No_Compression','Unicode_No_Compression','8bit','Default_Compression','Unicode_Compression') NOT NULL DEFAULT 'Default_No_Compression',
  `UDH` text NOT NULL,
  `SMSCNumber` varchar(20) NOT NULL DEFAULT '',
  `Class` int NOT NULL DEFAULT '-1',
  `TextDecoded` text NOT NULL,
  `ID` int unsigned NOT NULL AUTO_INCREMENT,
  `RecipientID` text NOT NULL,
  `Processed` enum('false','true') NOT NULL DEFAULT 'false',
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `keu_bayar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `keu_bayar` (
  `id_bayar` int NOT NULL AUTO_INCREMENT,
  `id_tagihan` int DEFAULT NULL,
  `bayar` int DEFAULT '0',
  `keterangan` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_bayar`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `keu_billing_bni`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `keu_billing_bni` (
  `trx_id` int NOT NULL,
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
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `keu_bni_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `keu_bni_log` (
  `no` int NOT NULL AUTO_INCREMENT,
  `kode_biling` varchar(30) NOT NULL,
  `nim` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `nama_biaya` varchar(100) DEFAULT NULL,
  `biaya` int DEFAULT NULL,
  `keterangan` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `status` int DEFAULT '0' COMMENT '0:belum lunas;1:sudah lunas;',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `keu_detailkomponen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `keu_detailkomponen` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tahun` varchar(1000) DEFAULT NULL,
  `semester` varchar(1000) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `gelombang` varchar(1000) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `jalur_pendaftaran` varchar(1000) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `sistem_kuliah` varchar(1000) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `kode_program_studi` varchar(1000) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `jenis_akun` varchar(1000) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `tarif` varchar(1000) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `cicilan` varchar(1000) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `keu_komponen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `keu_komponen` (
  `id_komponen` int NOT NULL AUTO_INCREMENT,
  `kode_komponen` varchar(255) DEFAULT NULL,
  `nama_komponen` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `dtime` datetime DEFAULT NULL,
  `trash` varchar(3) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT '0',
  PRIMARY KEY (`id_komponen`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `keu_master_tagihan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `keu_master_tagihan` (
  `nim` varchar(15) NOT NULL,
  `jenis` varchar(100) DEFAULT NULL,
  `spp_tetap` int DEFAULT '0',
  `spp_var` int DEFAULT '0',
  `daftar` int DEFAULT '0',
  `heregistrasi` int DEFAULT '0',
  `kemahasiswaan` int DEFAULT '0',
  `konversi` int DEFAULT '0',
  `act` int DEFAULT '0',
  `toefl` int DEFAULT '0',
  `bnsp` int DEFAULT '0',
  `spa` int DEFAULT '0',
  `spp_var20231` int DEFAULT '0',
  `no_va_bni` varchar(30) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`nim`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `keu_pengaturan_ukt`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `keu_pengaturan_ukt` (
  `id` int NOT NULL,
  `jumlah_cicilan` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `keu_responpaybni`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `keu_responpaybni` (
  `trx_id` varchar(30) DEFAULT NULL,
  `virtual_account` varchar(16) DEFAULT NULL,
  `trx_amount` int DEFAULT NULL,
  `payment_amount` int DEFAULT NULL,
  `cumulative_payment_amount` int DEFAULT NULL,
  `payment_ntb` varchar(20) DEFAULT NULL,
  `datetime_payment` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `keu_responpaybri`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `keu_responpaybri` (
  `partnerServiceId` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customerNo` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `virtualAccountNo` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `virtualAccountName` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `value` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `currency` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trxDateTime` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `channelCode` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sourceBankCode` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trxId` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paymentRequestId` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hashedSourceAccountNo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `idApp` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `passApp` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `keu_tagihan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `keu_tagihan` (
  `id_tagihan` int NOT NULL AUTO_INCREMENT,
  `no_va` varchar(50) DEFAULT NULL,
  `kode_biling` varchar(30) DEFAULT NULL,
  `nim` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `tahun` int DEFAULT NULL,
  `semester` int DEFAULT NULL,
  `nama_biaya` varchar(100) DEFAULT NULL,
  `biaya` int DEFAULT NULL,
  `cicilan` int DEFAULT '1',
  `keterangan` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `status` int DEFAULT '0' COMMENT '0:belum lunas;1:sudah lunas;',
  `tanggal_dispen` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_tagihan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `keu_tagihan_bni`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `keu_tagihan_bni` (
  `nim` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `kode_biling` varchar(30) NOT NULL,
  `nama_biaya` varchar(100) DEFAULT NULL,
  `biaya` int DEFAULT NULL,
  `keterangan` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `status` int DEFAULT '0' COMMENT '0:belum lunas;1:sudah lunas;',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `keu_tagihan_bri`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `keu_tagihan_bri` (
  `nim` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `kode_biling` varchar(30) NOT NULL,
  `nama_biaya` varchar(100) DEFAULT NULL,
  `biaya` int DEFAULT NULL,
  `keterangan` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `status` int DEFAULT '0' COMMENT '0:belum lunas;1:sudah lunas;',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`nim`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `keu_tagihan_copy1`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `keu_tagihan_copy1` (
  `id_tagihan` int NOT NULL AUTO_INCREMENT,
  `no_va` varchar(50) DEFAULT NULL,
  `kode_biling` varchar(30) DEFAULT NULL,
  `nim` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `tahun` int DEFAULT NULL,
  `semester` int DEFAULT NULL,
  `nama_biaya` varchar(100) DEFAULT NULL,
  `biaya` int DEFAULT NULL,
  `cicilan` int DEFAULT '1',
  `keterangan` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `status` int DEFAULT '0' COMMENT '0:belum lunas;1:sudah lunas;',
  `tanggal_dispen` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_tagihan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `keu_tagihan_va_bni`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `keu_tagihan_va_bni` (
  `kode_biling` varchar(30) NOT NULL,
  `nim` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `nama_biaya` varchar(100) DEFAULT NULL,
  `biaya` int DEFAULT NULL,
  `keterangan` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `status` int DEFAULT '0' COMMENT '0:belum lunas;1:sudah lunas;',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`kode_biling`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `keu_tagihan_va_bni_gagal`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `keu_tagihan_va_bni_gagal` (
  `kode_biling` varchar(30) NOT NULL,
  `nim` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `nama_biaya` varchar(100) DEFAULT NULL,
  `biaya` int DEFAULT NULL,
  `keterangan` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `status` int DEFAULT '0' COMMENT '0:belum lunas;1:sudah lunas;',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`kode_biling`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `keu_va`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `keu_va` (
  `nim` varchar(13) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `va_bni` varchar(30) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `va_bri` varchar(30) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `va_bsb` varchar(30) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `va_mandiri` varchar(30) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`nim`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `log_keu_billing_bni`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `log_request_bri`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `log_request_bri` (
  `id_log` int NOT NULL AUTO_INCREMENT,
  `partnerServiceId` varchar(8) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customerNo` varchar(13) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `virtualAccountNo` varchar(28) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trxDateInit` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `channelCode` varchar(4) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sourceBankCode` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `passApp` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `inquiryRequestId` varchar(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `idApp` varchar(8) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_log`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `logdel_adm_camaba`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `logdel_adm_camaba` (
  `id_camaba` int NOT NULL,
  `no_pendaftaran` varchar(15) DEFAULT NULL,
  `nik` varchar(25) DEFAULT NULL,
  `nisn` varchar(30) DEFAULT NULL,
  `tahun` year DEFAULT NULL,
  `semester` varchar(1) DEFAULT NULL,
  `gelombang_kegiatan_pmb` varchar(10) DEFAULT NULL,
  `kode_jalur_pmb` varchar(1) DEFAULT NULL,
  `kode_program_pendidikan` varchar(1) DEFAULT NULL,
  `kode_program_studi` varchar(5) DEFAULT NULL,
  `kode_fakultas` int DEFAULT NULL,
  `tanggal_pendaftaran` date DEFAULT NULL,
  `tanggal_diterima` date DEFAULT NULL,
  `status_diterima` varchar(1) DEFAULT NULL,
  `nama_camaba` varchar(50) DEFAULT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` varchar(1) DEFAULT NULL,
  `kode_agama` varchar(1) DEFAULT NULL,
  `kode_kewarganegaraan` varchar(1) DEFAULT NULL,
  `alamat_asal` varchar(255) DEFAULT NULL,
  `rt` varchar(5) DEFAULT NULL,
  `rw` varchar(5) DEFAULT NULL,
  `kode_kecamatan` varchar(5) DEFAULT NULL,
  `kode_kabupaten` varchar(5) DEFAULT NULL,
  `kode_provinsi` varchar(5) DEFAULT NULL,
  `kode_pos` varchar(10) DEFAULT NULL,
  `telp` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `pendidikan_terakhir` varchar(200) DEFAULT NULL,
  `alamat_slta` text,
  `jurusan_slta` varchar(45) DEFAULT NULL,
  `no_ijazah_slta` varchar(25) DEFAULT NULL,
  `tahun_ijazah_slta` varchar(10) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `trash` int DEFAULT '0',
  `status_keu` int DEFAULT '0',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id_camaba`),
  UNIQUE KEY `no_pendaftaran` (`no_pendaftaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `logdel_akd_detail_krs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `logdel_akd_detail_krs` (
  `id_detail_krs` int NOT NULL,
  `id_krs` int NOT NULL,
  `id_kelas` int NOT NULL,
  `nilai_akhir_huruf` varchar(5) DEFAULT NULL,
  `nilai_akhir_angka` float DEFAULT NULL,
  `nilai_uts` varchar(10) DEFAULT NULL,
  `dtime_krs` datetime DEFAULT NULL,
  `dtime_update` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY `id_detail_krs` (`id_detail_krs`,`id_krs`,`id_kelas`),
  KEY `id_krs` (`id_krs`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `logdel_akd_kelas_kuliah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `logdel_akd_kelas_kuliah` (
  `id_kelas` int NOT NULL,
  `id_tawar` int NOT NULL,
  `nama_kelas` varchar(10) NOT NULL,
  `hari` varchar(6) DEFAULT NULL,
  `jam_ke` int DEFAULT NULL,
  `jam_mulai` time DEFAULT NULL,
  `jam_selesai` time DEFAULT NULL,
  `kode_ruang` varchar(12) DEFAULT NULL,
  `kapasitas_ruang` int DEFAULT NULL,
  `jumlah_peserta` int DEFAULT '0',
  `kode_dosen` varchar(6) DEFAULT NULL,
  `kode_dosen2` varchar(6) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_kelas`),
  KEY `id_kelas` (`id_kelas`),
  KEY `id_tawar` (`id_tawar`),
  KEY `kode_ruang` (`kode_ruang`),
  KEY `kode_dosen` (`kode_dosen`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `logdel_akd_mahasiswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `logdel_akd_mahasiswa` (
  `id_mhs` int NOT NULL,
  `nim` varchar(20) DEFAULT NULL,
  `no_pendaftaran` varchar(20) DEFAULT NULL,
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
  `kode_agama` varchar(2) DEFAULT NULL,
  `status_nikah` varchar(2) DEFAULT NULL,
  `jenis_kelamin` varchar(5) DEFAULT NULL,
  `tahun_kurikulum` varchar(20) DEFAULT NULL,
  `foto` text,
  `status_mhs` varchar(2) DEFAULT NULL,
  `password_ortu` varchar(32) DEFAULT NULL,
  `password_mhs` varchar(32) DEFAULT NULL,
  `model_pembayaran` varchar(2) DEFAULT NULL,
  `dispensasi` int DEFAULT '0',
  `status_wali` int NOT NULL DEFAULT '0',
  `trash` int DEFAULT '0',
  `lulus` int DEFAULT '0' COMMENT '0:aktif;1:lulus;2:mengundurkandiri;3:dikeluarkan;',
  `import_alumni` int DEFAULT '0',
  `beasiswa` int DEFAULT '0',
  `id_dosen_wali` int DEFAULT NULL,
  `jenis_pembayaran` varchar(100) DEFAULT NULL,
  `jenis_pembayaran_keu` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `nim` (`nim`),
  UNIQUE KEY `no_pendaftaran` (`no_pendaftaran`),
  KEY `id_mhs` (`id_mhs`),
  KEY `tahun_angkatan` (`tahun_angkatan`),
  KEY `kode_program_studi` (`kode_program_studi`),
  KEY `kode_fakultas` (`kode_fakultas`),
  KEY `tahun_kurikulum` (`tahun_kurikulum`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `logdel_akd_penawaran_matakuliah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `logdel_akd_penawaran_matakuliah` (
  `id_tawar` int NOT NULL,
  `tahun` year NOT NULL,
  `semester` int NOT NULL DEFAULT '0',
  `id_matakuliah` int NOT NULL,
  `tahun_kurikulum` varchar(20) NOT NULL,
  `sks_matakuliah` tinyint(1) DEFAULT NULL,
  `smt_matakuliah` tinyint(1) DEFAULT NULL,
  `kode_program_studi` varchar(5) DEFAULT NULL,
  `kode_dosen` int DEFAULT NULL,
  `kode_dosen2` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_tawar`),
  KEY `id_tawar` (`id_tawar`),
  KEY `tahun` (`tahun`),
  KEY `id_matakuliah` (`id_matakuliah`),
  KEY `semester` (`semester`),
  KEY `tahun_kurikulum` (`tahun_kurikulum`),
  KEY `kode_program_studi` (`kode_program_studi`),
  KEY `kode_dosen` (`kode_dosen`),
  KEY `sks_matakuliah` (`sks_matakuliah`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mst_agama`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mst_agama` (
  `kode_agama` varchar(1) NOT NULL,
  `nama_agama` varchar(20) NOT NULL,
  PRIMARY KEY (`kode_agama`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mst_jenis_kelamin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mst_jenis_kelamin` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kode_jenis_kelamin` varchar(5) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `nama_jenis_kelamin` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mst_kewarganegaraan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mst_kewarganegaraan` (
  `kode_kewarganegaraan` varchar(1) NOT NULL,
  `nama_kewarganegaraan` varchar(25) NOT NULL,
  PRIMARY KEY (`kode_kewarganegaraan`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mst_pekerjaan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mst_pekerjaan` (
  `pekerjaan_id` int NOT NULL,
  `pekerjaan_nama` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `pekerjaan_singkatan` char(12) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mst_pendidikan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mst_pendidikan` (
  `pendidikan_id` int NOT NULL,
  `pendidikan_nama` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `pendidikan_singkatan` char(5) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  PRIMARY KEY (`pendidikan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mst_penghasilan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mst_penghasilan` (
  `penghasilan_id` int NOT NULL,
  `penghasilan_min` char(12) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `penghasilan_max` char(12) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `penghasilan_nama` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  PRIMARY KEY (`penghasilan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mst_status_nikah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mst_status_nikah` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kode_status_nikah` varchar(5) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `nama_status_nikah` varchar(30) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mst_treasure`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mst_treasure` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `jabatan` varchar(25) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `ip` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `page` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `eksekusi` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `dtime` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `outbox`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `outbox` (
  `UpdatedInDB` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `InsertIntoDB` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `SendingDateTime` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `SendBefore` time NOT NULL DEFAULT '23:59:59',
  `SendAfter` time NOT NULL DEFAULT '00:00:00',
  `Text` text,
  `DestinationNumber` varchar(20) NOT NULL DEFAULT '',
  `Coding` enum('Default_No_Compression','Unicode_No_Compression','8bit','Default_Compression','Unicode_Compression') NOT NULL DEFAULT 'Default_No_Compression',
  `UDH` text,
  `Class` int DEFAULT '-1',
  `TextDecoded` text NOT NULL,
  `ID` int unsigned NOT NULL AUTO_INCREMENT,
  `MultiPart` enum('false','true') DEFAULT 'false',
  `RelativeValidity` int DEFAULT '-1',
  `SenderID` varchar(255) DEFAULT NULL,
  `SendingTimeOut` timestamp NULL DEFAULT '0000-00-00 00:00:00',
  `DeliveryReport` enum('default','yes','no') DEFAULT 'default',
  `CreatorID` text NOT NULL,
  PRIMARY KEY (`ID`),
  KEY `outbox_date` (`SendingDateTime`,`SendingTimeOut`),
  KEY `outbox_sender` (`SenderID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `outbox_multipart`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `outbox_multipart` (
  `Text` text,
  `Coding` enum('Default_No_Compression','Unicode_No_Compression','8bit','Default_Compression','Unicode_Compression') NOT NULL DEFAULT 'Default_No_Compression',
  `UDH` text,
  `Class` int DEFAULT '-1',
  `TextDecoded` text,
  `ID` int unsigned NOT NULL DEFAULT '0',
  `SequencePosition` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`ID`,`SequencePosition`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_resets` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `payment_rules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_rules` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `aturannya` enum('KRS','KHS','UTS','UAS') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `komponen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cicilan` int unsigned NOT NULL DEFAULT '1',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `pbk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pbk` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `GroupID` int NOT NULL DEFAULT '-1',
  `Name` text NOT NULL,
  `Number` text NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `pbk_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pbk_groups` (
  `Name` text NOT NULL,
  `ID` int NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `phones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `phones` (
  `ID` text NOT NULL,
  `UpdatedInDB` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `InsertIntoDB` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `TimeOut` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `Send` enum('yes','no') NOT NULL DEFAULT 'no',
  `Receive` enum('yes','no') NOT NULL DEFAULT 'no',
  `IMEI` varchar(35) NOT NULL,
  `Client` text NOT NULL,
  `Battery` int NOT NULL DEFAULT '-1',
  `Signal` int NOT NULL DEFAULT '-1',
  `Sent` int NOT NULL DEFAULT '0',
  `Received` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`IMEI`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `pmb_detail_jalur_cek`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pmb_detail_jalur_cek` (
  `id` int NOT NULL,
  `kode_jalur_pmb` varchar(8) NOT NULL,
  `kode_detail_jalur` varchar(8) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_jalur` varchar(100) NOT NULL,
  `tahun` year DEFAULT NULL,
  `semester` varchar(1) DEFAULT NULL,
  `jenjang` varchar(2) DEFAULT NULL,
  `sistem_kuliah` bigint unsigned DEFAULT NULL,
  `gelombang` bigint unsigned DEFAULT NULL,
  `jenis_jalur_umum` enum('Reguler','RPL','Beasiswa','Karyawan','Lainnya') NOT NULL DEFAULT 'Lainnya',
  `deskripsi` varchar(255) DEFAULT NULL,
  `persyaratan` varchar(255) DEFAULT NULL,
  `biaya_pendaftaran` decimal(10,2) DEFAULT '0.00',
  `biaya_sks_rekognisi` decimal(10,2) DEFAULT NULL COMMENT 'Biaya rekognisi per SKS untuk jalur RPL',
  `jadwal_seleksi` date DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `status` tinyint DEFAULT '1' COMMENT '1=Aktif, 0=Tidak Aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `sentitems`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sentitems` (
  `UpdatedInDB` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `InsertIntoDB` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `SendingDateTime` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `DeliveryDateTime` timestamp NULL DEFAULT NULL,
  `Text` text NOT NULL,
  `DestinationNumber` varchar(20) NOT NULL DEFAULT '',
  `Coding` enum('Default_No_Compression','Unicode_No_Compression','8bit','Default_Compression','Unicode_Compression') NOT NULL DEFAULT 'Default_No_Compression',
  `UDH` text NOT NULL,
  `SMSCNumber` varchar(20) NOT NULL DEFAULT '',
  `Class` int NOT NULL DEFAULT '-1',
  `TextDecoded` text NOT NULL,
  `ID` int unsigned NOT NULL DEFAULT '0',
  `SenderID` varchar(255) NOT NULL,
  `SequencePosition` int NOT NULL DEFAULT '1',
  `Status` enum('SendingOK','SendingOKNoReport','SendingError','DeliveryOK','DeliveryFailed','DeliveryPending','DeliveryUnknown','Error') NOT NULL DEFAULT 'SendingOK',
  `StatusError` int NOT NULL DEFAULT '-1',
  `TPMR` int NOT NULL DEFAULT '-1',
  `RelativeValidity` int NOT NULL DEFAULT '-1',
  `CreatorID` text NOT NULL,
  PRIMARY KEY (`ID`,`SequencePosition`),
  KEY `sentitems_date` (`DeliveryDateTime`),
  KEY `sentitems_tpmr` (`TPMR`),
  KEY `sentitems_dest` (`DestinationNumber`),
  KEY `sentitems_sender` (`SenderID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `set_pass`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `set_pass` (
  `dasar_admin` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `dasar_mhs` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `simpeg_gol_darah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `simpeg_gol_darah` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='InnoDB free: 14336 kB';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `simpeg_golongan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `simpeg_golongan` (
  `id` int NOT NULL DEFAULT '0',
  `golongan` varchar(7) DEFAULT NULL,
  `pangkat` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `simpeg_hubungan_keluarga`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `simpeg_hubungan_keluarga` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `referensi` varchar(12) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 ROW_FORMAT=DYNAMIC COMMENT='InnoDB free: 14336 kB';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `simpeg_jenis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `simpeg_jenis` (
  `id` int NOT NULL AUTO_INCREMENT,
  `status` varchar(30) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `simpeg_jenis_mutasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `simpeg_jenis_mutasi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `jenis_mutasi` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `simpeg_jenjang_pendidikan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `simpeg_jenjang_pendidikan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `jenjang_pendidikan` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `simpeg_jk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `simpeg_jk` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='InnoDB free: 14336 kB';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `simpeg_pegawai`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `simpeg_pegawai` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nik` varchar(19) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `npwp` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nidn` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nopeg` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nip` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nuptk` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pak` int DEFAULT NULL,
  `noregistrasi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_kabupaten` varchar(6) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_kecamatan` varchar(7) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_provinsi` varchar(6) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_agama` varchar(1) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `agama` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telp_rumah` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hp` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_up` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gelar_depan` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gelar_belakang` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tempat_lahir` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gol_darah` varchar(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kode_status_kawin` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_kawin` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pensiun` int NOT NULL DEFAULT '56',
  `kode_mutasi` int NOT NULL DEFAULT '0',
  `tanggal_masuk` date DEFAULT NULL,
  `kode_jenis` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `semester_ta` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kode_status_pegawai` tinyint DEFAULT NULL,
  `nomor_sk` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_sk` date DEFAULT NULL,
  `tanggal_awal_kontrak` date DEFAULT NULL,
  `tanggal_akhir_kontrak` date DEFAULT NULL,
  `kode_unit` tinyint DEFAULT NULL,
  `kode_penempatan` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kode_prodi` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kode_pendidikan_masuk` tinyint DEFAULT NULL,
  `kode_pendidikan_sekarang` tinyint DEFAULT NULL,
  `golongan_masuk` tinyint DEFAULT NULL,
  `tmt_capeg` date DEFAULT NULL,
  `keluar` enum('YA','TIDAK') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tgl_keluar` date DEFAULT NULL,
  `cara_keluar` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pass_dosen` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `simpeg_pendidikan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `simpeg_ref_anak`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `simpeg_ref_anak` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `id_pegawai` int NOT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `pekerjaan` varchar(40) DEFAULT NULL,
  `id_pendidikan` int DEFAULT NULL,
  `hubungan` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='InnoDB free: 14336 kB';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `simpeg_ref_bahasa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `simpeg_ref_bahasa` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `id_pegawai` int NOT NULL,
  `bahasa` varchar(50) DEFAULT NULL,
  `kemampuan` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='InnoDB free: 14336 kB';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `simpeg_ref_ortu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `simpeg_ref_ortu` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `id_pegawai` int NOT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `pekerjaan` varchar(40) DEFAULT NULL,
  `id_pendidikan` int DEFAULT NULL,
  `hubungan` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='InnoDB free: 14336 kB';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `simpeg_ref_sekolah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `simpeg_ref_sekolah` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `id_pegawai` int NOT NULL,
  `tingkat` varchar(20) DEFAULT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `lokasi` varchar(200) DEFAULT NULL,
  `jurusan` varchar(30) DEFAULT NULL,
  `tanggal_ijazah` date DEFAULT NULL,
  `nomor_ijazah` varchar(100) DEFAULT NULL,
  `nama_kepala` varchar(40) DEFAULT NULL,
  `status` varchar(6) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='InnoDB free: 14336 kB';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `simpeg_ref_suamiistri`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `simpeg_ref_suamiistri` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `id_pegawai` int NOT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `pekerjaan` varchar(40) DEFAULT NULL,
  `id_pendidikan` int DEFAULT NULL,
  `hubungan` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='InnoDB free: 14336 kB';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `simpeg_riwayat_cuti`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `simpeg_riwayat_cuti` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `id_pegawai` int NOT NULL,
  `jenis_cuti` varchar(150) DEFAULT NULL,
  `nomor_surat_cuti` varchar(150) DEFAULT NULL,
  `tanggal_surat_cuti` date DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `keterangan` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='InnoDB free: 14336 kB';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `simpeg_riwayat_jabatan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `simpeg_riwayat_jabatan` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `id_pegawai` int NOT NULL,
  `jabatan` varchar(70) DEFAULT NULL,
  `tmt` date DEFAULT NULL,
  `sampai` date DEFAULT NULL,
  `status` varchar(40) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='InnoDB free: 14336 kB';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `simpeg_riwayat_mutasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `simpeg_riwayat_mutasi` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `id_pegawai` int NOT NULL,
  `id_jenis_mutasi` int DEFAULT NULL,
  `nomor_sk` varchar(150) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='InnoDB free: 14336 kB';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `simpeg_riwayat_pangkat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `simpeg_riwayat_pangkat` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `id_pegawai` int NOT NULL,
  `pangkat` varchar(70) DEFAULT NULL,
  `id_golongan` int DEFAULT NULL,
  `jenis_pangkat` varchar(100) DEFAULT NULL,
  `tmt` date DEFAULT NULL,
  `tanggal_sk` date DEFAULT NULL,
  `pejabat_sk` varchar(50) DEFAULT NULL,
  `nomor_sk` varchar(50) DEFAULT NULL,
  `status` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='InnoDB free: 14336 kB';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `simpeg_riwayat_penghargaan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `simpeg_riwayat_penghargaan` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `id_pegawai` int NOT NULL,
  `penghargaan` varchar(150) DEFAULT NULL,
  `instansi` varchar(150) DEFAULT NULL,
  `tahun` varchar(4) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='InnoDB free: 14336 kB';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `simpeg_riwayat_training`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `simpeg_riwayat_training` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `id_pegawai` int NOT NULL,
  `training` varchar(150) DEFAULT NULL,
  `penyelenggara` varchar(150) DEFAULT NULL,
  `tahun` varchar(4) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='InnoDB free: 14336 kB';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `simpeg_setting`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `simpeg_setting` (
  `id` int NOT NULL AUTO_INCREMENT,
  `setting` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `value` text CHARACTER SET latin1 COLLATE latin1_swedish_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `simpeg_status_nikah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `simpeg_status_nikah` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='InnoDB free: 14336 kB';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `simpeg_status_pegawai`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `simpeg_status_pegawai` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='InnoDB free: 14336 kB';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `tbl1`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl1` (
  `nim` varchar(20) NOT NULL,
  `ket` varchar(100) DEFAULT NULL,
  `angsuran1` int DEFAULT NULL,
  `angsuran2` int DEFAULT NULL,
  `angsuran3` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temp`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temp` (
  `nd` varchar(255) DEFAULT NULL,
  `nb` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temp_adm_camaba`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temp_adm_camaba` (
  `id_camaba` int NOT NULL AUTO_INCREMENT,
  `no_pendaftaran` varchar(50) DEFAULT NULL,
  `nik` varchar(25) DEFAULT NULL,
  `nisn` varchar(30) DEFAULT NULL,
  `tahun` year DEFAULT NULL,
  `semester` varchar(1) DEFAULT NULL,
  `gelombang_kegiatan_pmb` varchar(10) DEFAULT NULL,
  `kode_jalur_pmb` varchar(1) DEFAULT NULL,
  `kode_program_pendidikan` varchar(1) DEFAULT NULL,
  `kode_program_studi` varchar(5) DEFAULT NULL,
  `kode_fakultas` int DEFAULT NULL,
  `tanggal_pendaftaran` date DEFAULT NULL,
  `tanggal_diterima` date DEFAULT NULL,
  `status_diterima` varchar(1) DEFAULT NULL,
  `nama_camaba` varchar(50) DEFAULT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` varchar(1) DEFAULT NULL,
  `kode_agama` varchar(1) DEFAULT NULL,
  `kode_kewarganegaraan` varchar(1) DEFAULT NULL,
  `alamat_asal` varchar(255) DEFAULT NULL,
  `rt` varchar(5) DEFAULT NULL,
  `rw` varchar(5) DEFAULT NULL,
  `kode_kecamatan` varchar(5) DEFAULT NULL,
  `kode_kabupaten` varchar(5) DEFAULT NULL,
  `kode_provinsi` varchar(5) DEFAULT NULL,
  `kode_pos` varchar(10) DEFAULT NULL,
  `telp` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `pendidikan_terakhir` varchar(200) DEFAULT NULL,
  `alamat_slta` text,
  `jurusan_slta` varchar(45) DEFAULT NULL,
  `no_ijazah_slta` varchar(25) DEFAULT NULL,
  `tahun_ijazah_slta` varchar(10) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `trash` int DEFAULT '0',
  `status_keu` int DEFAULT '0',
  `jenis_bayar` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_camaba`),
  UNIQUE KEY `no_pendaftaran` (`no_pendaftaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temp_adm_camaba1`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temp_adm_camaba1` (
  `id_camaba` int NOT NULL AUTO_INCREMENT,
  `no_pendaftaran` varchar(50) DEFAULT NULL,
  `nik` varchar(25) DEFAULT NULL,
  `nisn` varchar(30) DEFAULT NULL,
  `tahun` year DEFAULT NULL,
  `semester` varchar(1) DEFAULT NULL,
  `gelombang_kegiatan_pmb` varchar(10) DEFAULT NULL,
  `kode_jalur_pmb` varchar(1) DEFAULT NULL,
  `kode_program_pendidikan` varchar(1) DEFAULT NULL,
  `kode_program_studi` varchar(5) DEFAULT NULL,
  `kode_fakultas` int DEFAULT NULL,
  `tanggal_pendaftaran` date DEFAULT NULL,
  `tanggal_diterima` date DEFAULT NULL,
  `status_diterima` varchar(1) DEFAULT NULL,
  `nama_camaba` varchar(50) DEFAULT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` varchar(1) DEFAULT NULL,
  `kode_agama` varchar(1) DEFAULT NULL,
  `kode_kewarganegaraan` varchar(1) DEFAULT NULL,
  `alamat_asal` varchar(255) DEFAULT NULL,
  `rt` varchar(5) DEFAULT NULL,
  `rw` varchar(5) DEFAULT NULL,
  `kode_kecamatan` varchar(5) DEFAULT NULL,
  `kode_kabupaten` varchar(5) DEFAULT NULL,
  `kode_provinsi` varchar(5) DEFAULT NULL,
  `kode_pos` varchar(10) DEFAULT NULL,
  `telp` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `pendidikan_terakhir` varchar(200) DEFAULT NULL,
  `alamat_slta` text,
  `jurusan_slta` varchar(45) DEFAULT NULL,
  `no_ijazah_slta` varchar(25) DEFAULT NULL,
  `tahun_ijazah_slta` varchar(10) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `trash` int DEFAULT '0',
  `status_keu` int DEFAULT '0',
  `jenis_bayar` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_camaba`),
  UNIQUE KEY `no_pendaftaran` (`no_pendaftaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temp_adm_camaba2`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temp_adm_camaba2` (
  `id_camaba` int NOT NULL AUTO_INCREMENT,
  `no_pendaftaran` varchar(50) DEFAULT NULL,
  `nik` varchar(25) DEFAULT NULL,
  `nisn` varchar(30) DEFAULT NULL,
  `tahun` year DEFAULT NULL,
  `semester` varchar(1) DEFAULT NULL,
  `gelombang_kegiatan_pmb` varchar(10) DEFAULT NULL,
  `kode_jalur_pmb` varchar(1) DEFAULT NULL,
  `kode_program_pendidikan` varchar(1) DEFAULT NULL,
  `kode_program_studi` varchar(5) DEFAULT NULL,
  `kode_fakultas` int DEFAULT NULL,
  `tanggal_pendaftaran` date DEFAULT NULL,
  `tanggal_diterima` date DEFAULT NULL,
  `status_diterima` varchar(1) DEFAULT NULL,
  `nama_camaba` varchar(50) DEFAULT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` varchar(1) DEFAULT NULL,
  `kode_agama` varchar(1) DEFAULT NULL,
  `kode_kewarganegaraan` varchar(1) DEFAULT NULL,
  `alamat_asal` varchar(255) DEFAULT NULL,
  `rt` varchar(5) DEFAULT NULL,
  `rw` varchar(5) DEFAULT NULL,
  `kode_kecamatan` varchar(5) DEFAULT NULL,
  `kode_kabupaten` varchar(5) DEFAULT NULL,
  `kode_provinsi` varchar(5) DEFAULT NULL,
  `kode_pos` varchar(10) DEFAULT NULL,
  `telp` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `pendidikan_terakhir` varchar(200) DEFAULT NULL,
  `alamat_slta` text,
  `jurusan_slta` varchar(45) DEFAULT NULL,
  `no_ijazah_slta` varchar(25) DEFAULT NULL,
  `tahun_ijazah_slta` varchar(10) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `trash` int DEFAULT '0',
  `status_keu` int DEFAULT '0',
  `jenis_bayar` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_camaba`),
  UNIQUE KEY `no_pendaftaran` (`no_pendaftaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temp_adm_camaba3`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temp_adm_camaba3` (
  `id_camaba` int NOT NULL AUTO_INCREMENT,
  `no_pendaftaran` varchar(50) DEFAULT NULL,
  `nik` varchar(25) DEFAULT NULL,
  `nisn` varchar(30) DEFAULT NULL,
  `tahun` year DEFAULT NULL,
  `semester` varchar(1) DEFAULT NULL,
  `gelombang_kegiatan_pmb` varchar(10) DEFAULT NULL,
  `kode_jalur_pmb` varchar(1) DEFAULT NULL,
  `kode_program_pendidikan` varchar(1) DEFAULT NULL,
  `kode_program_studi` varchar(5) DEFAULT NULL,
  `kode_fakultas` int DEFAULT NULL,
  `tanggal_pendaftaran` date DEFAULT NULL,
  `tanggal_diterima` date DEFAULT NULL,
  `status_diterima` varchar(1) DEFAULT NULL,
  `nama_camaba` varchar(50) DEFAULT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` varchar(1) DEFAULT NULL,
  `kode_agama` varchar(1) DEFAULT NULL,
  `kode_kewarganegaraan` varchar(1) DEFAULT NULL,
  `alamat_asal` varchar(255) DEFAULT NULL,
  `rt` varchar(5) DEFAULT NULL,
  `rw` varchar(5) DEFAULT NULL,
  `kode_kecamatan` varchar(5) DEFAULT NULL,
  `kode_kabupaten` varchar(5) DEFAULT NULL,
  `kode_provinsi` varchar(5) DEFAULT NULL,
  `kode_pos` varchar(10) DEFAULT NULL,
  `telp` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `pendidikan_terakhir` varchar(200) DEFAULT NULL,
  `alamat_slta` text,
  `jurusan_slta` varchar(45) DEFAULT NULL,
  `no_ijazah_slta` varchar(25) DEFAULT NULL,
  `tahun_ijazah_slta` varchar(10) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `trash` int DEFAULT '0',
  `status_keu` int DEFAULT '0',
  `jenis_bayar` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_camaba`),
  UNIQUE KEY `no_pendaftaran` (`no_pendaftaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temp_adm_camaba4`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temp_adm_camaba4` (
  `id_camaba` int NOT NULL AUTO_INCREMENT,
  `no_pendaftaran` varchar(50) DEFAULT NULL,
  `nik` varchar(25) DEFAULT NULL,
  `nisn` varchar(30) DEFAULT NULL,
  `tahun` year DEFAULT NULL,
  `semester` varchar(1) DEFAULT NULL,
  `gelombang_kegiatan_pmb` varchar(10) DEFAULT NULL,
  `kode_jalur_pmb` varchar(1) DEFAULT NULL,
  `kode_program_pendidikan` varchar(1) DEFAULT NULL,
  `kode_program_studi` varchar(5) DEFAULT NULL,
  `kode_fakultas` int DEFAULT NULL,
  `tanggal_pendaftaran` date DEFAULT NULL,
  `tanggal_diterima` date DEFAULT NULL,
  `status_diterima` varchar(1) DEFAULT NULL,
  `nama_camaba` varchar(50) DEFAULT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` varchar(1) DEFAULT NULL,
  `kode_agama` varchar(1) DEFAULT NULL,
  `kode_kewarganegaraan` varchar(1) DEFAULT NULL,
  `alamat_asal` varchar(255) DEFAULT NULL,
  `rt` varchar(5) DEFAULT NULL,
  `rw` varchar(5) DEFAULT NULL,
  `kode_kecamatan` varchar(5) DEFAULT NULL,
  `kode_kabupaten` varchar(5) DEFAULT NULL,
  `kode_provinsi` varchar(5) DEFAULT NULL,
  `kode_pos` varchar(10) DEFAULT NULL,
  `telp` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `pendidikan_terakhir` varchar(200) DEFAULT NULL,
  `alamat_slta` text,
  `jurusan_slta` varchar(45) DEFAULT NULL,
  `no_ijazah_slta` varchar(25) DEFAULT NULL,
  `tahun_ijazah_slta` varchar(10) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `trash` int DEFAULT '0',
  `status_keu` int DEFAULT '0',
  `jenis_bayar` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_camaba`),
  UNIQUE KEY `no_pendaftaran` (`no_pendaftaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temp_akd_mahasiswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temp_akd_mahasiswa` (
  `id_mhs` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) DEFAULT NULL,
  `no_pendaftaran` varchar(50) DEFAULT NULL,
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
  `kode_agama` varchar(2) DEFAULT NULL,
  `status_nikah` varchar(2) DEFAULT NULL,
  `jenis_kelamin` varchar(5) DEFAULT NULL,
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
  KEY `tahun_kurikulum` (`tahun_kurikulum`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temp_akd_mahasiswa1`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temp_akd_mahasiswa1` (
  `id_mhs` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) DEFAULT NULL,
  `no_pendaftaran` varchar(50) DEFAULT NULL,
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
  `kode_agama` varchar(2) DEFAULT NULL,
  `status_nikah` varchar(2) DEFAULT NULL,
  `jenis_kelamin` varchar(5) DEFAULT NULL,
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
  KEY `tahun_kurikulum` (`tahun_kurikulum`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temp_akd_mahasiswa2`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temp_akd_mahasiswa2` (
  `id_mhs` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) DEFAULT NULL,
  `no_pendaftaran` varchar(50) DEFAULT NULL,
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
  `kode_agama` varchar(2) DEFAULT NULL,
  `status_nikah` varchar(2) DEFAULT NULL,
  `jenis_kelamin` varchar(5) DEFAULT NULL,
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
  KEY `tahun_kurikulum` (`tahun_kurikulum`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temp_akd_mahasiswa3`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temp_akd_mahasiswa3` (
  `id_mhs` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) DEFAULT NULL,
  `no_pendaftaran` varchar(50) DEFAULT NULL,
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
  `kode_agama` varchar(2) DEFAULT NULL,
  `status_nikah` varchar(2) DEFAULT NULL,
  `jenis_kelamin` varchar(5) DEFAULT NULL,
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
  KEY `tahun_kurikulum` (`tahun_kurikulum`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temp_akd_mahasiswa4`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temp_akd_mahasiswa4` (
  `id_mhs` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) DEFAULT NULL,
  `no_pendaftaran` varchar(50) DEFAULT NULL,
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
  `kode_agama` varchar(2) DEFAULT NULL,
  `status_nikah` varchar(2) DEFAULT NULL,
  `jenis_kelamin` varchar(5) DEFAULT NULL,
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
  KEY `tahun_kurikulum` (`tahun_kurikulum`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temp_akd_matakuliah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temp_akd_matakuliah` (
  `id_matakuliah` int NOT NULL AUTO_INCREMENT,
  `tahun_kurikulum` varchar(100) NOT NULL,
  `kode_matakuliah` varchar(100) NOT NULL,
  `nama_matakuliah` varchar(100) NOT NULL,
  `nama_matakuliah_inggris` varchar(100) DEFAULT NULL,
  `sks_matakuliah` tinyint NOT NULL,
  `smt_matakuliah` tinyint NOT NULL,
  `kode_sifat_matakuliah` varchar(100) DEFAULT NULL,
  `kode_jenis_matakuliah` varchar(100) DEFAULT NULL,
  `kode_program_studi` varchar(100) NOT NULL,
  `kode_fakultas` varchar(100) DEFAULT NULL,
  `dosen_pengampu` varchar(100) DEFAULT NULL,
  `kode_bayar` tinyint DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_matakuliah`),
  KEY `id_matakuliah` (`id_matakuliah`),
  KEY `tahun_kurikulum` (`tahun_kurikulum`),
  KEY `kode_matakuliah` (`kode_matakuliah`),
  KEY `kode_program_studi` (`kode_program_studi`),
  KEY `kode_fakultas` (`kode_fakultas`),
  KEY `dosen_pengampu` (`dosen_pengampu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temp_akd_penawaran_matakuliah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temp_akd_penawaran_matakuliah` (
  `id_tawar` int NOT NULL AUTO_INCREMENT,
  `tahun` year NOT NULL,
  `semester` int NOT NULL DEFAULT '0',
  `id_matakuliah` int NOT NULL,
  `tahun_kurikulum` varchar(20) NOT NULL,
  `sks_matakuliah` tinyint(1) DEFAULT NULL,
  `smt_matakuliah` tinyint(1) DEFAULT NULL,
  `kode_program_studi` varchar(5) DEFAULT NULL,
  `kode_dosen` int DEFAULT NULL,
  `kode_dosen2` int DEFAULT NULL,
  `nilai_excel` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `name_created` varchar(100) DEFAULT NULL,
  `name_updated` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_tawar`),
  KEY `id_tawar` (`id_tawar`),
  KEY `tahun` (`tahun`),
  KEY `id_matakuliah` (`id_matakuliah`),
  KEY `semester` (`semester`),
  KEY `tahun_kurikulum` (`tahun_kurikulum`),
  KEY `kode_program_studi` (`kode_program_studi`),
  KEY `kode_dosen` (`kode_dosen`),
  KEY `sks_matakuliah` (`sks_matakuliah`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temp_aktivitasnilai`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temp_aktivitasnilai` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `id_konversi_aktivitas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_matkul` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_mata_kuliah` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_aktivitas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_anggota` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_mahasiswa` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nim` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sks_mata_kuliah` float NOT NULL,
  `nilai_angka` float NOT NULL,
  `nilai_indeks` float NOT NULL,
  `nilai_huruf` varchar(6) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_semester` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_semester` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_sync` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_matakuliah` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_kelas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_krs` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temp_data_mhs_nilai_convert`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temp_ekuilvalen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temp_ekuilvalen` (
  `Matakuliah_lama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Matakuliah_baru` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tahun` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temp_ekuilvalen1`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temp_ekuilvalen1` (
  `Matakuliah_lama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Matakuliah_baru` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tahun` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temp_kip`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temp_kip` (
  `nim` varchar(255) NOT NULL,
  PRIMARY KEY (`nim`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temp_mhs_dosen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temp_mhs_dosen` (
  `nim` varchar(100) DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `nama_dosen` varchar(100) DEFAULT NULL,
  `id_dosen` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temp_nim`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temp_nim` (
  `nim` varchar(15) NOT NULL,
  `keterangan` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`nim`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temp_nimbisakrs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temp_nimbisakrs` (
  `nim` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temp_nimkrs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temp_nimkrs` (
  `nim` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temp_pegawai`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temp_pegawai` (
  `id` int NOT NULL,
  `kode_prodi` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temp_praktikum`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temp_praktikum` (
  `nim` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jumlah` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temp_tagihan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temp_tagihan` (
  `NIM` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Periode` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `kode_semester` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Jenis_tagihan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Cicilan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Tagihan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Denda` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Pembayaran` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Lunas` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Sisa_tagihan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `temp_tagihan1`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `temp_tagihan1` (
  `NIM` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Periode` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `kode_semester` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Jenis_tagihan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Cicilan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Tagihan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Denda` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Pembayaran` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Lunas` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Sisa_tagihan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `tmp_beasiswanim`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tmp_beasiswanim` (
  `nim` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `tmp_mastermatkul`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tmp_mastermatkul` (
  `id_jenj_didik` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tgl_create` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_matkul` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jns_mk` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kel_mk` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kode_mata_kuliah` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_mata_kuliah` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sks_mata_kuliah` decimal(4,2) DEFAULT NULL,
  `id_prodi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_program_studi` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_jenis_mata_kuliah` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_kelompok_mata_kuliah` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sks_tatap_muka` decimal(4,2) DEFAULT NULL,
  `sks_praktek` decimal(4,2) DEFAULT NULL,
  `sks_praktek_lapangan` decimal(4,2) DEFAULT NULL,
  `sks_simulasi` decimal(4,2) DEFAULT NULL,
  `metode_kuliah` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ada_sap` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ada_silabus` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ada_bahan_ajar` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ada_acara_praktek` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ada_diktat` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_mulai_efektif` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_selesai_efektif` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_kelompok_mata_kuliah` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_jenis_mata_kuliah` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_sync` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `nm_module` varchar(20) DEFAULT NULL,
  `kode_group` int DEFAULT NULL,
  `username` varchar(35) DEFAULT NULL,
  `pass` varchar(60) DEFAULT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `jabatan` varchar(35) DEFAULT NULL,
  `kode_fakultas` varchar(15) DEFAULT NULL,
  `kode_prodi` varchar(10) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `telp` varchar(50) DEFAULT NULL,
  `foto` varchar(50) DEFAULT NULL,
  `input_date` datetime DEFAULT NULL,
  `last_update` datetime DEFAULT NULL,
  `aktif` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_dosen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_dosen` (
  `id_userpeg` int NOT NULL AUTO_INCREMENT,
  `id_pegawai` int DEFAULT NULL,
  `email_login` varchar(60) DEFAULT NULL,
  `password` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `dosen_wali` int DEFAULT '0' COMMENT '0=bukan dosen wali; 1=dosen wali',
  `name_updated` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_userpeg`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_pegawai`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_pegawai` (
  `id_userpeg` int NOT NULL AUTO_INCREMENT,
  `id_pegawai` int DEFAULT NULL,
  `password` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`id_userpeg`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `userkeu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `userkeu` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(50) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `level` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1,'2014_10_12_000000_create_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (2,'2014_10_12_100000_create_password_resets_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (3,'2019_08_19_000000_create_failed_jobs_table',1);
