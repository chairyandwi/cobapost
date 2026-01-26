<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('akd_komposisi_nilai', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_kelas')->index();
            $table->decimal('bobot_kehadiran', 5, 2)->default(10);
            $table->decimal('bobot_tugas', 5, 2)->default(20);
            $table->decimal('bobot_uts', 5, 2)->default(30);
            $table->decimal('bobot_uas', 5, 2)->default(40);
            $table->string('name_created')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('akd_komposisi_nilai');
    }
};
