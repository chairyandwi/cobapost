<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddKodeProdiHostToAkdPenawaranMatakuliahTable extends Migration
{
    public function up()
    {
        Schema::table('akd_penawaran_matakuliah', function (Blueprint $table) {
            if (!Schema::hasColumn('akd_penawaran_matakuliah', 'kode_prodi_host')) {
                $table->string('kode_prodi_host', 10)->nullable()->after('kode_program_studi');
            }
        });
    }

    public function down()
    {
        Schema::table('akd_penawaran_matakuliah', function (Blueprint $table) {
            if (Schema::hasColumn('akd_penawaran_matakuliah', 'kode_prodi_host')) {
                $table->dropColumn('kode_prodi_host');
            }
        });
    }
}
