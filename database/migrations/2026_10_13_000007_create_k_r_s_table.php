<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('KRS', function (Blueprint $table) {
            $table->increments('id_krs');
            $table->string('nim');
            $table->foreign('nim')->references('nim')->on('Mahasiswa');
            $table->unsignedInteger('id_jadwal');
            $table->foreign('id_jadwal')->references('id_jadwal')->on('Jadwal_Perkuliahan');
            $table->string('tahun_akademik');
            $table->string('semester_tipe', 255);
            $table->string('status_persetujuan', 255)->nullable()->default('Pending');
            $table->timestamp('tgl_pengajuan');

        });
    }

    public function down()
    {
        Schema::dropIfExists('KRS');
    }
};
