<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RuangKelasSeeder extends Seeder
{
    public function run(): void
    {
        $gedung = ['Gedung Utama', 'Gedung Lab', 'Kampus 4', 'Gedung Fakultas', 'Gedung Pascasarjana'];
        $kapasitasPilihan = [30, 35, 40, 45, 50, 60, 100];

        $data = [];
        for ($i = 1; $i <= 1000; $i++) {
            $kodeGedung = $gedung[array_rand($gedung)];
            $nomorRuang = str_pad($i, 4, '0', STR_PAD_LEFT);

            $data[] = [
                'nama_ruang' => "Ruang {$nomorRuang} - {$kodeGedung}",
                'kapasitas'  => $kapasitasPilihan[array_rand($kapasitasPilihan)],
            ];
        }

        // Insert sekaligus 1000 data
        DB::table('ruang_kelas')->insert($data);

        $this->command->info('Berhasil menambahkan 1000 data ke tabel ruang_kelas!');
    }
}