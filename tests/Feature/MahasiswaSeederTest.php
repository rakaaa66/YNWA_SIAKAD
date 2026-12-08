<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Database\Seeders\MahasiswaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MahasiswaSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_seeds_ten_distinct_accounts_that_can_log_in(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(MahasiswaSeeder::class);

        $this->assertDatabaseCount('Mahasiswa', 10);
        $this->assertDatabaseHas('Mahasiswa', [
            'nim' => '2026000001',
            'nama_lengkap' => 'Mahasiswa Percobaan 01',
            'email' => 'mahasiswa01@example.test',
        ]);
        $this->assertDatabaseHas('Mahasiswa', [
            'nim' => '2026000010',
            'nama_lengkap' => 'Mahasiswa Percobaan 10',
            'email' => 'mahasiswa10@example.test',
        ]);

        $this->post('/login', [
            'email' => 'mahasiswa01@example.test',
            'password' => 'password123',
        ])->assertRedirect(route('krs.index'));
    }
}
