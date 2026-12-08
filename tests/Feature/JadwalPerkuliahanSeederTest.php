<?php

namespace Tests\Feature;

use Database\Seeders\JadwalPerkuliahanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class JadwalPerkuliahanSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_adds_sample_offerings_and_is_safe_to_run_again(): void
    {
        $programId = DB::table('Program_Studi')->insertGetId([
            'kode_prodi' => 'TI',
            'nama_prodi' => 'Teknik Informatika',
        ], 'id_prodi');
        DB::table('Dosen')->insert([
            'nip_nidn' => '198501010001',
            'nama_lengkap' => 'Dosen Pengampu',
            'email' => 'dosen@example.test',
            'password' => 'hashed-password',
            'no_hp' => '08123456789',
            'id_prodi' => $programId,
        ]);
        DB::table('Mata_Kuliah')->insert([
            'kode_mk' => 'TI100',
            'nama_mk' => 'Mata Kuliah Uji',
            'sks' => 3,
            'semester_paket' => now()->month >= 8 || now()->month <= 1 ? 1 : 2,
            'id_prodi' => $programId,
        ]);
        DB::table('Ruang_Kelas')->insert([
            'id_ruang' => 1,
            'nama_ruang' => 'Ruang Uji',
            'kapasitas' => 30,
        ]);

        $this->seed(JadwalPerkuliahanSeeder::class);
        $this->assertDatabaseCount('Jadwal_Perkuliahan', 1);
        $this->assertDatabaseHas('Ruang_Kelas', [
            'id_ruang' => 1,
            'kapasitas' => 5,
        ]);

        $this->seed(JadwalPerkuliahanSeeder::class);
        $this->assertDatabaseCount('Jadwal_Perkuliahan', 1);
        $this->assertDatabaseHas('Ruang_Kelas', [
            'id_ruang' => 1,
            'kapasitas' => 5,
        ]);
    }
}
