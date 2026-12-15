<?php

namespace Tests\Feature;

use Database\Seeders\JadwalPerkuliahanSeeder;
use Database\Seeders\KrsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class KrsSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_seeds_eight_semesters_for_ten_students_and_is_safe_to_run_again(): void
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

        $mahasiswa = [];
        for ($number = 1; $number <= 10; $number++) {
            $nim = '202600'.str_pad((string) $number, 4, '0', STR_PAD_LEFT);
            $mahasiswa[] = [
                'nim' => $nim,
                'nama_lengkap' => "Mahasiswa {$number}",
                'email' => "mahasiswa{$number}@example.test",
                'password' => 'hashed-password',
                'no_hp' => '08123456789',
                'alamat' => 'Alamat Uji',
                'status_pembayaran' => 'Lunas',
                'id_prodi' => $programId,
                'nip_dpa' => '198501010001',
            ];
        }
        DB::table('Mahasiswa')->insert($mahasiswa);

        $mataKuliahs = [];
        $ruangKelas = [];
        $idRuang = 1;

        for ($semesterKe = 1; $semesterKe <= 8; $semesterKe++) {
            for ($kelas = 1; $kelas <= 2; $kelas++) {
                $kodeMataKuliah = sprintf('TI%02d%d', $semesterKe, $kelas);
                $mataKuliahs[] = [
                    'kode_mk' => $kodeMataKuliah,
                    'nama_mk' => "Mata Kuliah Semester {$semesterKe} Kelas {$kelas}",
                    'sks' => 3,
                    'semester_paket' => $semesterKe,
                    'id_prodi' => $programId,
                ];
                $ruangKelas[] = [
                    'id_ruang' => $idRuang,
                    'nama_ruang' => "Ruang Uji {$idRuang}",
                    'kapasitas' => 5,
                ];
                $idRuang++;
            }
        }

        DB::table('Mata_Kuliah')->insert($mataKuliahs);
        DB::table('Ruang_Kelas')->insert($ruangKelas);

        $this->seed(JadwalPerkuliahanSeeder::class);
        $this->seed(KrsSeeder::class);

        $this->assertDatabaseCount('KRS', 80);
        $this->assertSame(10, DB::table('KRS')->distinct()->count('nim'));
        $this->assertSame(
            array_fill(1, 8, 10),
            DB::table('KRS')
                ->join('Jadwal_Perkuliahan', 'Jadwal_Perkuliahan.id_jadwal', '=', 'KRS.id_jadwal')
                ->join('Mata_Kuliah', 'Mata_Kuliah.kode_mk', '=', 'Jadwal_Perkuliahan.kode_mk')
                ->select('Mata_Kuliah.semester_paket', DB::raw('COUNT(*) as total'))
                ->groupBy('Mata_Kuliah.semester_paket')
                ->orderBy('Mata_Kuliah.semester_paket')
                ->pluck('total', 'semester_paket')
                ->all(),
        );
        $this->assertSame(0, DB::table('KRS')
            ->leftJoin('Mahasiswa', 'Mahasiswa.nim', '=', 'KRS.nim')
            ->whereNull('Mahasiswa.nim')
            ->count());
        $this->assertSame(0, DB::table('KRS')
            ->join('Jadwal_Perkuliahan', 'Jadwal_Perkuliahan.id_jadwal', '=', 'KRS.id_jadwal')
            ->whereColumn('KRS.tahun_akademik', '!=', 'Jadwal_Perkuliahan.tahun_akademik')
            ->orWhereColumn('KRS.semester_tipe', '!=', 'Jadwal_Perkuliahan.semester_tipe')
            ->count());

        $this->seed(JadwalPerkuliahanSeeder::class);
        $this->seed(KrsSeeder::class);

        $this->assertDatabaseCount('KRS', 80);
    }
}
