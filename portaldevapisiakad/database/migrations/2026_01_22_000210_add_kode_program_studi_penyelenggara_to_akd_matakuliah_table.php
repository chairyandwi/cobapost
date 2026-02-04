<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('akd_matakuliah', function (Blueprint $table) {
            $table->string('kode_program_studi_penyelenggara', 5)->nullable()
                ->after('kode_program_studi');
        });
    }

    public function down(): void
    {
        Schema::table('akd_matakuliah', function (Blueprint $table) {
            $table->dropColumn('kode_program_studi_penyelenggara');
        });
    }
};
