<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KrsRegistrationTest extends TestCase
{
    use RefreshDatabase;

    private string $nim = '2026000001';

    private int $jadwalId;

    private int $prodiId;

    private int $prodiLainId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prodiId = DB::table('Program_Studi')->insertGetId([
            'kode_prodi' => 'TI',
            'nama_prodi' => 'Teknik Informatika',
        ], 'id_prodi');
        $this->prodiLainId = DB::table('Program_Studi')->insertGetId([
            'kode_prodi' => 'SI',
            'nama_prodi' => 'Sistem Informasi',
        ], 'id_prodi');

        DB::table('Dosen')->insert([
            'nip_nidn' => '198501010001',
            'nama_lengkap' => 'Dosen Pengampu',
            'email' => 'dosen@example.test',
            'password' => Hash::make('password'),
            'no_hp' => '08123456789',
            'id_prodi' => $this->prodiId,
        ]);
        DB::table('Mahasiswa')->insert([
            'nim' => $this->nim,
            'nama_lengkap' => 'Mahasiswa Uji',
            'email' => 'mahasiswa@example.test',
            'password' => Hash::make('password123'),
            'no_hp' => '08123456789',
            'alamat' => 'Alamat Uji',
            'status_pembayaran' => 'Lunas',
            'id_prodi' => $this->prodiId,
            'nip_dpa' => '198501010001',
        ]);
        DB::table('Mata_Kuliah')->insert([
            [
                'kode_mk' => 'TI100',
                'nama_mk' => 'Basis Data',
                'sks' => 3,
                'semester_paket' => 3,
                'id_prodi' => $this->prodiId,
            ],
            [
                'kode_mk' => 'SI100',
                'nama_mk' => 'Mata Kuliah Luar Prodi',
                'sks' => 2,
                'semester_paket' => 3,
                'id_prodi' => $this->prodiLainId,
            ],
        ]);
        DB::table('Ruang_Kelas')->insert([
            'id_ruang' => 1,
            'nama_ruang' => 'Ruang Uji',
            'kapasitas' => 1,
        ]);

        $this->jadwalId = DB::table('Jadwal_Perkuliahan')->insertGetId([
            'kode_mk' => 'TI100',
            'nip_dosen' => '198501010001',
            'id_ruang' => 1,
            'tahun_akademik' => '2026/2027',
            'semester_tipe' => 'Ganjil',
            'hari' => 'Senin',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:00:00',
        ], 'id_jadwal');
        DB::table('Jadwal_Perkuliahan')->insert([
            'id_jadwal' => 2,
            'kode_mk' => 'SI100',
            'nip_dosen' => '198501010001',
            'id_ruang' => 1,
            'tahun_akademik' => '2026/2027',
            'semester_tipe' => 'Ganjil',
            'hari' => 'Selasa',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:00:00',
        ]);
    }

    public function test_student_login_only_shows_offerings_for_their_program(): void
    {
        $this->post('/login', [
            'email' => 'mahasiswa@example.test',
            'password' => 'password123',
        ])->assertRedirect(route('krs.index'));

        $this->get('/krs')
            ->assertOk()
            ->assertSee('Basis Data')
            ->assertDontSee('Mata Kuliah Luar Prodi');
    }

    public function test_student_can_add_a_class_once(): void
    {
        $this->loginAsStudent();

        $this->post('/krs', ['id_jadwal' => $this->jadwalId])
            ->assertRedirect(route('krs.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('KRS', [
            'nim' => $this->nim,
            'id_jadwal' => $this->jadwalId,
            'status_persetujuan' => 'Pending',
        ]);

        $this->from('/krs')->post('/krs', ['id_jadwal' => $this->jadwalId])
            ->assertSessionHasErrors('id_jadwal');
        $this->assertDatabaseCount('KRS', 1);
    }

    public function test_class_availability_reflects_new_enrollments(): void
    {
        $this->loginAsStudent();

        $this->getJson(route('krs.availability'))
            ->assertOk()
            ->assertJsonPath('0.id', $this->jadwalId)
            ->assertJsonPath('0.enrolled', 0)
            ->assertJsonPath('0.capacity', 1);

        $this->post('/krs', ['id_jadwal' => $this->jadwalId])->assertRedirect(route('krs.index'));

        $this->getJson(route('krs.availability'))
            ->assertOk()
            ->assertJsonPath('0.enrolled', 1);
    }

    public function test_full_class_rejects_another_enrollment(): void
    {
        DB::table('Mahasiswa')->insert([
            'nim' => '2026000002',
            'nama_lengkap' => 'Mahasiswa Lain',
            'email' => 'lain@example.test',
            'password' => Hash::make('password123'),
            'no_hp' => '08123456780',
            'alamat' => 'Alamat Uji',
            'status_pembayaran' => 'Lunas',
            'id_prodi' => $this->prodiId,
            'nip_dpa' => '198501010001',
        ]);
        DB::table('KRS')->insert([
            'nim' => '2026000002',
            'id_jadwal' => $this->jadwalId,
            'tahun_akademik' => '2026/2027',
            'semester_tipe' => 'Ganjil',
            'status_persetujuan' => 'Pending',
            'tgl_pengajuan' => now(),
        ]);

        $this->loginAsStudent();

        $this->from('/krs')->post('/krs', ['id_jadwal' => $this->jadwalId])
            ->assertSessionHasErrors('id_jadwal');
        $this->assertDatabaseCount('KRS', 1);
    }

    public function test_student_cannot_add_an_offering_from_another_program(): void
    {
        $this->loginAsStudent();

        $this->post('/krs', ['id_jadwal' => 2])->assertForbidden();
        $this->assertDatabaseCount('KRS', 0);
    }

    private function loginAsStudent(): void
    {
        $this->post('/login', [
            'email' => 'mahasiswa@example.test',
            'password' => 'password123',
        ])->assertRedirect(route('krs.index'));
    }
}
