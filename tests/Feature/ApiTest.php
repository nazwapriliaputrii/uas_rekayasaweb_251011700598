<?php

namespace Tests\Feature;

use App\Models\{Bidang, Lowongan, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    private function buatUser(string $role): User
    {
        $user = User::factory()->create(['role' => $role]);
        if ($role === 'perusahaan') {
            $user->perusahaan()->create(['nama' => 'PT Uji']);
        }
        if ($role === 'pelamar') {
            $user->pelamar()->create(['cv_path' => 'cv/uji.pdf']);
        }
        return $user;
    }

    private function buatLowongan(User $perusahaan): Lowongan
    {
        $bidang = Bidang::firstOrCreate(['nama' => 'Teknologi']);
        return Lowongan::create([
            'perusahaan_id' => $perusahaan->perusahaan->id,
            'bidang_id' => $bidang->id,
            'judul' => 'Staff IT',
            'deskripsi' => 'Uji',
            'jenis' => 'kerja',
            'batas_waktu' => now()->addDays(5),
        ]);
    }

    public function test_login_api_mengembalikan_token(): void
    {
        $user = $this->buatUser('pelamar');

        $this->postJson('/api/v1/login', ['email' => $user->email, 'password' => 'password'])
            ->assertOk()
            ->assertJsonStructure(['success', 'message', 'data' => ['token', 'token_type', 'user']]);
    }

    public function test_login_api_password_salah_401(): void
    {
        $user = $this->buatUser('pelamar');

        $this->postJson('/api/v1/login', ['email' => $user->email, 'password' => 'salah'])
            ->assertStatus(401)
            ->assertJson(['success' => false]);
    }

    public function test_api_tanpa_token_ditolak_401(): void
    {
        $this->getJson('/api/v1/lowongan')->assertUnauthorized();
    }

    public function test_daftar_lowongan_dengan_pagination(): void
    {
        $perusahaan = $this->buatUser('perusahaan');
        $this->buatLowongan($perusahaan);
        Sanctum::actingAs($this->buatUser('pelamar'));

        $this->getJson('/api/v1/lowongan?per_page=5')
            ->assertOk()
            ->assertJsonPath('data.meta.total', 1)
            ->assertJsonPath('data.items.0.judul', 'Staff IT');
    }

    public function test_perusahaan_membuat_lowongan_201_dan_validasi_422(): void
    {
        $bidang = Bidang::create(['nama' => 'Desain']);
        Sanctum::actingAs($this->buatUser('perusahaan'));

        $this->postJson('/api/v1/lowongan', [])
            ->assertStatus(422)
            ->assertJson(['success' => false]);

        $this->postJson('/api/v1/lowongan', [
            'bidang_id' => $bidang->id,
            'judul' => 'Desainer',
            'deskripsi' => 'Uji',
            'jenis' => 'magang',
            'batas_waktu' => now()->addDays(3)->format('Y-m-d H:i:s'),
        ])->assertStatus(201)->assertJsonPath('data.judul', 'Desainer');
    }

    public function test_pelamar_tidak_boleh_membuat_lowongan_403(): void
    {
        Sanctum::actingAs($this->buatUser('pelamar'));

        $this->postJson('/api/v1/lowongan', [])->assertForbidden();
    }

    public function test_lowongan_tidak_ada_404(): void
    {
        Sanctum::actingAs($this->buatUser('pelamar'));

        $this->getJson('/api/v1/lowongan/9999')->assertNotFound();
    }

    public function test_endpoint_lamar_menolak_lamaran_ganda(): void
    {
        $lowongan = $this->buatLowongan($this->buatUser('perusahaan'));
        Sanctum::actingAs($this->buatUser('pelamar'));

        $this->postJson("/api/v1/lowongan/{$lowongan->id}/lamar")->assertStatus(201);
        $this->postJson("/api/v1/lowongan/{$lowongan->id}/lamar")->assertStatus(422);
    }
}