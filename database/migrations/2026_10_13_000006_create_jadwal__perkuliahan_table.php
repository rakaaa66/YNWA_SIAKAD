<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('Jadwal_Perkuliahan', function (Blueprint $table) {
            $table->increments('id_jadwal');
            $table->string('kode_mk');
            $table->foreign('kode_mk')->references('kode_mk')->on('Mata_Kuliah');
            $table->string('nip_dosen');
            $table->foreign('nip_dosen')->references('nip_nidn')->on('Dosen');
            $table->unsignedInteger('id_ruang');
            $table->foreign('id_ruang')->references('id_ruang')->on('Ruang_Kelas');
            $table->string('tahun_akademik');
            $table->string('semester_tipe');
            $table->string('hari');
            $table->time('jam_mulai');
            $table->time('jam_selesai');

        });
    }

    public function down()
    {
        Schema::dropIfExists('Jadwal_Perkuliahan');
    }
};
