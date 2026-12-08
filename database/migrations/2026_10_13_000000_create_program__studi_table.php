<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('Program_Studi', function (Blueprint $table) {
            $table->id('id_prodi');
            $table->string('kode_prodi')->unique();
            $table->string('nama_prodi');

        });
    }

    public function down()
    {
        Schema::dropIfExists('Program_Studi');
    }
};
