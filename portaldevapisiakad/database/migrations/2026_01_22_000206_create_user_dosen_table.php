<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `user_dosen` (
  `id_userpeg` int NOT NULL AUTO_INCREMENT,
  `id_pegawai` int DEFAULT NULL,
  `email_login` varchar(60) DEFAULT NULL,
  `password` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `dosen_wali` int DEFAULT '0' COMMENT '0=bukan dosen wali; 1=dosen wali',
  `name_updated` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_userpeg`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('user_dosen');
    }
};
