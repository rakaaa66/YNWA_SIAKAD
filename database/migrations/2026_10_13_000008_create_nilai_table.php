<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('Nilai', function (Blueprint $table) {
            $table->increments('id_nilai');
            $table->unsignedInteger('id_krs');
            $table->foreign('id_krs')->references('id_krs')->on('KRS');
            $table->string('nilai_angka');
            $table->string('nilai_huruf');
            $table->string('bobot');
            $table->boolean('is_locked')->default(false);

        });
    }

    public function down()
    {
        Schema::dropIfExists('Nilai');
    }
};
