<?php

namespace Database\Seeders;

use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // 1. Cek & buat data dummy Program_Studi jika kosong
        $prodiCount = DB::table('Program_Studi')->count();
        if ($prodiCount === 0) {
            $this->command->info('Mengisi data awal Program_Studi...');
            DB::table('Program_Studi')->insert([
                ['kode_prodi' => 'TI', 'nama_prodi' => 'Teknik Informatika'],
                ['kode_prodi' => 'SI', 'nama_prodi' => 'Sistem Informasi'],
                ['kode_prodi' => 'TRI', 'nama_prodi' => 'Teknologi Informasi'],
            ]);
        }

        // 2. Cek & buat data dummy Dosen jika kosong
        $dosenCount = DB::table('Dosen')->count();
        if ($dosenCount === 0) {
            $this->command->info('Mengisi data awal Dosen...');
            $prodiIds = DB::table('Program_Studi')->pluck('id_prodi')->toArray();
            for ($d = 1; $d <= 10; $d++) {
                DB::table('Dosen')->insert([
                    'nip_nidn' => '19850101'.str_pad($d, 4, '0', STR_PAD_LEFT),
                    'nama_lengkap' => $faker->name,
                    'email' => $faker->unique()->safeEmail,
                    'password' => Hash::make('password123'),
                    'no_hp' => $faker->phoneNumber,
                    'id_prodi' => $faker->randomElement($prodiIds),
                ]);
            }
        }

        $dosenPembimbing = DB::table('Dosen')->orderBy('nip_nidn')->first();
        $password = Hash::make('password123');

        $this->command->info('Membuat 10 akun mahasiswa percobaan...');

        for ($number = 1; $number <= 10; $number++) {
            $suffix = str_pad((string) $number, 2, '0', STR_PAD_LEFT);
            $nim = '2026'.str_pad((string) $number, 6, '0', STR_PAD_LEFT);

            DB::table('Mahasiswa')->updateOrInsert(
                ['nim' => $nim],
                [
                    'nama_lengkap' => "Mahasiswa Percobaan {$suffix}",
                    'email' => "mahasiswa{$suffix}@example.test",
                    'password' => $password,
                    'no_hp' => '081234567890',
                    'alamat' => 'Alamat Percobaan',
                    'status_pembayaran' => 'Lunas',
                    'id_prodi' => $dosenPembimbing->id_prodi,
                    'nip_dpa' => $dosenPembimbing->nip_nidn,
                ],
            );
        }

        $this->command->info('10 akun mahasiswa percobaan siap digunakan.');
    }
}
