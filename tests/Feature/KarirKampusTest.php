<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KarirKampusTest extends TestCase
{
    use RefreshDatabase;

    // 1. Halaman login dapat dibuka
    public function test_halaman_login_dapat_dibuka(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    // 2. Halaman register dapat dibuka
    public function test_halaman_register_dapat_dibuka(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    // 3. Login dengan akun valid berhasil
    public function test_pengguna_dapat_login_dengan_akun_valid(): void
    {
        $user = User::factory()->create([
            'name' => 'Admin Testing',
            'email' => 'admin.testing@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $response = $this->post('/login', [
            'email' => 'admin.testing@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
    }

    // 4. Login dengan password salah ditolak
    public function test_login_dengan_password_salah_ditolak(): void
    {
        User::factory()->create([
            'email' => 'admin.testing@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $response = $this->post('/login', [
            'email' => 'admin.testing@example.com',
            'password' => 'password_salah',
        ]);

        $response->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    // 5. Dashboard tidak dapat diakses tanpa login
    public function test_dashboard_mengharuskan_pengguna_login(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    // 6. API daftar lowongan mengembalikan JSON
    public function test_api_daftar_lowongan_mengembalikan_json(): void
    {
        $response = $this->getJson('/api/v1/lowongan');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Data lowongan berhasil diambil.',
            ]);
    }
}
