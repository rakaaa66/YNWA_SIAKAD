<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('Ruang_Kelas', function (Blueprint $table) {
            $table->increments('id_ruang');
            $table->string('nama_ruang')->unique();
            $table->integer('kapasitas');

        });
    }

    public function down()
    {
        Schema::dropIfExists('Ruang_Kelas');
    }
};
