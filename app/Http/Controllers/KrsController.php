<?php

namespace App\Http\Controllers;

use App\Models\JadwalPerkuliahan;
use App\Models\KR;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KrsController extends Controller
{
    public function availability(): JsonResponse
    {
        $mahasiswa = Auth::guard('mahasiswa')->user();

        $jadwals = JadwalPerkuliahan::query()
            ->whereHas('mataKuliah', fn (Builder $query) => $query->where('id_prodi', $mahasiswa->id_prodi))
            ->with('ruangKela')
            ->withCount('kRS')
            ->orderBy('id_jadwal')
            ->get()
            ->map(fn (JadwalPerkuliahan $jadwal) => [
                'id' => $jadwal->id_jadwal,
                'enrolled' => $jadwal->k_r_s_count,
                'capacity' => $jadwal->ruangKela->kapasitas,
            ]);

        return response()->json($jadwals);
    }

    public function index(): View
    {
        $mahasiswa = Auth::guard('mahasiswa')->user();

        $jadwals = JadwalPerkuliahan::query()
            ->whereHas('mataKuliah', fn (Builder $query) => $query->where('id_prodi', $mahasiswa->id_prodi))
            ->with(['mataKuliah', 'dosen', 'ruangKela'])
            ->withCount('kRS')
            ->orderBy('tahun_akademik')
            ->orderBy('semester_tipe')
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        $krsMahasiswa = KR::query()
            ->where('nim', $mahasiswa->nim)
            ->with(['jadwalPerkuliahan.mataKuliah', 'jadwalPerkuliahan.dosen', 'jadwalPerkuliahan.ruangKela'])
            ->orderByDesc('tgl_pengajuan')
            ->get();

        $jadwalTerdaftar = $krsMahasiswa->pluck('id_jadwal')->all();

        return view('krs.index', compact('mahasiswa', 'jadwals', 'krsMahasiswa', 'jadwalTerdaftar'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_jadwal' => ['required', 'integer', 'exists:Jadwal_Perkuliahan,id_jadwal'],
        ]);
        $mahasiswa = Auth::guard('mahasiswa')->user();

        DB::transaction(function () use ($data, $mahasiswa): void {
            $jadwal = JadwalPerkuliahan::query()
                ->whereKey($data['id_jadwal'])
                ->lockForUpdate()
                ->firstOrFail();

            $mataKuliah = $jadwal->mataKuliah;
            if ((string) $mataKuliah->id_prodi !== (string) $mahasiswa->id_prodi) {
                abort(403);
            }

            $sudahTerdaftar = KR::query()
                ->where('nim', $mahasiswa->nim)
                ->where('tahun_akademik', $jadwal->tahun_akademik)
                ->where('semester_tipe', $jadwal->semester_tipe)
                ->whereHas('jadwalPerkuliahan', fn (Builder $query) => $query->where('kode_mk', $jadwal->kode_mk))
                ->exists();

            if ($sudahTerdaftar) {
                throw ValidationException::withMessages([
                    'id_jadwal' => 'Mata kuliah ini sudah ada di KRS Anda untuk semester tersebut.',
                ]);
            }

            $kapasitas = $jadwal->ruangKela->kapasitas;
            $jumlahPeserta = KR::query()->where('id_jadwal', $jadwal->id_jadwal)->count();

            if ($jumlahPeserta >= $kapasitas) {
                throw ValidationException::withMessages([
                    'id_jadwal' => 'Kelas sudah penuh. Silakan pilih jadwal lain.',
                ]);
            }

            KR::query()->create([
                'nim' => $mahasiswa->nim,
                'id_jadwal' => $jadwal->id_jadwal,
                'tahun_akademik' => $jadwal->tahun_akademik,
                'semester_tipe' => $jadwal->semester_tipe,
                'status_persetujuan' => 'Pending',
                'tgl_pengajuan' => now(),
            ]);
        });

        return redirect()->route('krs.index')->with('status', 'Mata kuliah berhasil ditambahkan ke KRS.');
    }
}
