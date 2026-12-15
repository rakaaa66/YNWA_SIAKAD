<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KrsSeeder extends Seeder
{
    public function run(): void
    {
        $mahasiswa = DB::table('Mahasiswa')
            ->orderBy('nim')
            ->limit(10)
            ->get();

        if ($mahasiswa->count() < 10) {
            $this->command->warn('Seeder KRS membutuhkan 10 data mahasiswa yang valid.');

            return;
        }

        $jadwals = DB::table('Jadwal_Perkuliahan as jadwal')
            ->join('Mata_Kuliah as mata_kuliah', 'mata_kuliah.kode_mk', '=', 'jadwal.kode_mk')
            ->join('Ruang_Kelas as ruang', 'ruang.id_ruang', '=', 'jadwal.id_ruang')
            ->select('jadwal.*', 'mata_kuliah.id_prodi', 'mata_kuliah.semester_paket', 'ruang.kapasitas')
            ->orderBy('jadwal.id_jadwal')
            ->get()
            ->groupBy('id_prodi');

        if ($jadwals->isEmpty()) {
            $this->command->warn('Seeder KRS membutuhkan jadwal perkuliahan yang valid.');

            return;
        }

        $jumlahPeserta = DB::table('KRS')
            ->select('id_jadwal', DB::raw('COUNT(*) as total'))
            ->groupBy('id_jadwal')
            ->pluck('total', 'id_jadwal')
            ->all();
        $krsYangSudahAda = [];

        foreach (DB::table('KRS')->get(['nim', 'id_jadwal']) as $krs) {
            $krsYangSudahAda[$krs->nim.':'.$krs->id_jadwal] = true;
        }

        $tahunMulaiSekarang = now()->month >= 8 ? now()->year : now()->year - 1;
        $semesterSekarang = now()->month >= 8 || now()->month <= 1 ? 'Ganjil' : 'Genap';
        $tahunAkhirRiwayat = $semesterSekarang === 'Ganjil' ? $tahunMulaiSekarang - 1 : $tahunMulaiSekarang;
        $tahunAwalRiwayat = $tahunAkhirRiwayat - 3;
        $pengajuan = [];

        foreach ($mahasiswa as $student) {
            $jadwalMahasiswa = $jadwals->get((string) $student->id_prodi, collect());

            for ($semesterKe = 1; $semesterKe <= 8; $semesterKe++) {
                $tahunMulaiSemester = $tahunAwalRiwayat + intdiv($semesterKe - 1, 2);
                $tahunAkademik = $tahunMulaiSemester.'/'.($tahunMulaiSemester + 1);
                $tipeSemester = $semesterKe % 2 === 1 ? 'Ganjil' : 'Genap';
                $jadwalTerpilih = $jadwalMahasiswa
                    ->where('semester_paket', $semesterKe)
                    ->where('tahun_akademik', $tahunAkademik)
                    ->where('semester_tipe', $tipeSemester)
                    ->first(function ($jadwal) use ($student, $jumlahPeserta, $krsYangSudahAda): bool {
                        $kunciKrs = $student->nim.':'.$jadwal->id_jadwal;

                        return isset($krsYangSudahAda[$kunciKrs])
                            || ($jumlahPeserta[$jadwal->id_jadwal] ?? 0) < $jadwal->kapasitas;
                    });

                if (! $jadwalTerpilih) {
                    $this->command->warn("Jadwal semester {$semesterKe} atau kapasitas tidak tersedia untuk mahasiswa {$student->nim}; tidak ada KRS yang ditambahkan.");

                    return;
                }

                $kunciKrs = $student->nim.':'.$jadwalTerpilih->id_jadwal;
                if (! isset($krsYangSudahAda[$kunciKrs])) {
                    $pengajuan[] = [
                        'nim' => $student->nim,
                        'id_jadwal' => $jadwalTerpilih->id_jadwal,
                        'tahun_akademik' => $jadwalTerpilih->tahun_akademik,
                        'semester_tipe' => $jadwalTerpilih->semester_tipe,
                        'status_persetujuan' => 'Pending',
                        'tgl_pengajuan' => now(),
                    ];
                    $jumlahPeserta[$jadwalTerpilih->id_jadwal] = ($jumlahPeserta[$jadwalTerpilih->id_jadwal] ?? 0) + 1;
                    $krsYangSudahAda[$kunciKrs] = true;
                }
            }
        }

        DB::transaction(function () use ($pengajuan): void {
            foreach ($pengajuan as $data) {
                DB::table('KRS')->insert($data);
            }
        });

        $this->command->info('80 data KRS untuk 10 mahasiswa dan 8 semester berhasil disiapkan.');
    }
}
