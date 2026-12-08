<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        Schema::create('Mahasiswa', function (Blueprint $table) {
            $table->string('nim')->primary();
            $table->string('nama_lengkap');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('no_hp');
            $table->text('alamat');
            $table->string('status_pembayaran')->default('Belum');
            $table->unsignedBigInteger('id_prodi');
            $table->foreign('id_prodi')->references('id_prodi')->on('Program_Studi');
            $table->string('nip_dpa');
            $table->foreign('nip_dpa')->references('nip_nidn')->on('Dosen');

        });
    }

    public function down()
    {
        Schema::dropIfExists('Mahasiswa');
    }
};
