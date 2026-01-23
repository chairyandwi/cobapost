<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE `group_user` (
  `id_group` int NOT NULL AUTO_INCREMENT,
  `nm_module` varchar(50) NOT NULL DEFAULT '',
  PRIMARY KEY (`id_group`),
  KEY `mod` (`nm_module`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('group_user');
    }
};
