<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JadwalPerkuliahanSeeder extends Seeder
{
    public function run(): void
    {
        $tahunMulai = now()->month >= 8 ? now()->year : now()->year - 1;
        $tahunAkademik = $tahunMulai.'/'.($tahunMulai + 1);
        $semester = now()->month >= 8 || now()->month <= 1 ? 'Ganjil' : 'Genap';
        $semesterPaket = $semester === 'Ganjil' ? 1 : 0;
        $dosen = DB::table('Dosen')->orderBy('nip_nidn')->get()->groupBy('id_prodi');
        $ruangIds = DB::table('Ruang_Kelas')->where('kapasitas', '>', 0)->orderBy('id_ruang')->pluck('id_ruang')->all();

        if ($ruangIds === []) {
            $this->command->warn('Tidak ada ruang berkapasitas untuk membuat jadwal contoh.');

            return;
        }

        $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $slotWaktu = [
            ['08:00:00', '10:00:00'],
            ['10:30:00', '12:30:00'],
            ['13:00:00', '15:00:00'],
        ];
        $jadwalBaru = [];
        $ruangUntukKelas = DB::table('Jadwal_Perkuliahan')
            ->where('tahun_akademik', $tahunAkademik)
            ->where('semester_tipe', $semester)
            ->pluck('id_ruang')
            ->all();
        $slotIndex = 0;

        $programIds = DB::table('Mata_Kuliah')->distinct()->orderBy('id_prodi')->pluck('id_prodi');

        foreach ($programIds as $programId) {
            $pengampu = $dosen->get($programId)?->first();

            if (! $pengampu) {
                $this->command->warn("Tidak ada dosen untuk program studi {$programId}; jadwal contoh dilewati.");

                continue;
            }

            $mataKuliahs = DB::table('Mata_Kuliah')
                ->where('id_prodi', $programId)
                ->whereRaw('semester_paket % 2 = ?', [$semesterPaket])
                ->orderBy('kode_mk')
                ->limit(5)
                ->get();

            foreach ($mataKuliahs as $mataKuliah) {
                $sudahAda = DB::table('Jadwal_Perkuliahan')
                    ->where('kode_mk', $mataKuliah->kode_mk)
                    ->where('tahun_akademik', $tahunAkademik)
                    ->where('semester_tipe', $semester)
                    ->exists();

                if (! $sudahAda) {
                    $waktu = $slotWaktu[$slotIndex % count($slotWaktu)];
                    $idRuang = $ruangIds[$slotIndex % count($ruangIds)];
                    $jadwalBaru[] = [
                        'kode_mk' => $mataKuliah->kode_mk,
                        'nip_dosen' => $pengampu->nip_nidn,
                        'id_ruang' => $idRuang,
                        'tahun_akademik' => $tahunAkademik,
                        'semester_tipe' => $semester,
                        'hari' => $hari[intdiv($slotIndex, count($slotWaktu)) % count($hari)],
                        'jam_mulai' => $waktu[0],
                        'jam_selesai' => $waktu[1],
                    ];
                    $ruangUntukKelas[] = $idRuang;
                }

                $slotIndex++;
            }
        }

        $tahunAkhirRiwayat = $semester === 'Ganjil' ? $tahunMulai - 1 : $tahunMulai;
        $tahunAwalRiwayat = $tahunAkhirRiwayat - 3;

        for ($semesterKe = 1; $semesterKe <= 8; $semesterKe++) {
            $tahunMulaiSemester = $tahunAwalRiwayat + intdiv($semesterKe - 1, 2);
            $tahunAkademikSemester = $tahunMulaiSemester.'/'.($tahunMulaiSemester + 1);
            $tipeSemester = $semesterKe % 2 === 1 ? 'Ganjil' : 'Genap';

            foreach ($programIds as $programId) {
                $pengampu = $dosen->get($programId)?->first();

                if (! $pengampu) {
                    continue;
                }

                $mataKuliahs = DB::table('Mata_Kuliah')
                    ->where('id_prodi', $programId)
                    ->where('semester_paket', $semesterKe)
                    ->orderBy('kode_mk')
                    ->limit(2)
                    ->get();

                if ($mataKuliahs->count() < 2) {
                    $this->command->warn("Dibutuhkan minimal dua mata kuliah semester {$semesterKe} untuk program studi {$programId}.");

                    continue;
                }

                $kodeMataKuliahs = $mataKuliahs->pluck('kode_mk')->all();
                $kodeMataKuliahTerjadwal = DB::table('Jadwal_Perkuliahan')
                    ->where('tahun_akademik', $tahunAkademikSemester)
                    ->where('semester_tipe', $tipeSemester)
                    ->whereIn('kode_mk', $kodeMataKuliahs)
                    ->pluck('kode_mk')
                    ->all();

                foreach ($mataKuliahs as $mataKuliah) {
                    if (in_array($mataKuliah->kode_mk, $kodeMataKuliahTerjadwal, true)) {
                        continue;
                    }

                    $waktu = $slotWaktu[$slotIndex % count($slotWaktu)];
                    $idRuang = $ruangIds[$slotIndex % count($ruangIds)];
                    $jadwalBaru[] = [
                        'kode_mk' => $mataKuliah->kode_mk,
                        'nip_dosen' => $pengampu->nip_nidn,
                        'id_ruang' => $idRuang,
                        'tahun_akademik' => $tahunAkademikSemester,
                        'semester_tipe' => $tipeSemester,
                        'hari' => $hari[intdiv($slotIndex, count($slotWaktu)) % count($hari)],
                        'jam_mulai' => $waktu[0],
                        'jam_selesai' => $waktu[1],
                    ];
                    $ruangUntukKelas[] = $idRuang;
                    $slotIndex++;
                }
            }
        }

        if ($jadwalBaru !== []) {
            DB::table('Jadwal_Perkuliahan')->insert($jadwalBaru);
        }

        if ($ruangUntukKelas !== []) {
            DB::table('Ruang_Kelas')
                ->whereIn('id_ruang', array_unique($ruangUntukKelas))
                ->update(['kapasitas' => 5]);
        }

        $this->command->info(count($jadwalBaru).' jadwal contoh berhasil ditambahkan.');
    }
}
