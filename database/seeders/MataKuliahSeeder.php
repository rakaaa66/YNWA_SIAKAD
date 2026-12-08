<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MataKuliahSeeder extends Seeder
{
    public function run(): void
    {
        // Cari otomatis nama tabel & kolom induk dari relasi foreign key id_prodi
        $fk = DB::selectOne("
            SELECT REFERENCED_TABLE_NAME AS tabel, REFERENCED_COLUMN_NAME AS kolom
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'mata_kuliah'
              AND COLUMN_NAME = 'id_prodi'
              AND REFERENCED_TABLE_NAME IS NOT NULL
        ");

        if (!$fk) {
            $this->command->error('Relasi foreign key id_prodi tidak ditemukan. Cek nama tabel mata kuliah!');
            return;
        }

        // Ambil daftar ID valid dari tabel induk yang ditemukan
        $prodiIds = DB::table($fk->tabel)->pluck($fk->kolom)->toArray();

        if (empty($prodiIds)) {
            $this->command->warn("Tabel '{$fk->tabel}' masih kosong! Isi minimal 1 data terlebih dahulu.");
            return;
        }

        $daftarMatkul = [
            'Algoritma dan Pemrograman',
            'Basis Data',
            'Rekayasa Perangkat Lunak',
            'Sistem Informasi Manajemen',
            'Jaringan Komputer',
            'Pemrograman Web',
            'Struktur Data',
            'Analisis dan Perancangan Sistem',
            'Tata Kelola TI',
            'Kecerdasan Buatan',
            'Data Mining',
            'Keamanan Sistem Informasi',
            'Interaksi Manusia dan Komputer',
            'Manajemen Proyek TI',
            'Sistem Operasi',
        ];

        $data = [];
        for ($i = 1; $i <= 1000; $i++) {
            $data[] = [
                'kode_mk'        => 'MK' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'nama_mk'        => $daftarMatkul[array_rand($daftarMatkul)] . ' ' . $i,
                'sks'            => rand(2, 4),
                'semester_paket' => rand(1, 8),
                'id_prodi'       => $prodiIds[array_rand($prodiIds)],
            ];
        }

        DB::table('mata_kuliah')->insert($data);
        $this->command->info('Berhasil menambahkan 1000 data mata kuliah!');
    }
}