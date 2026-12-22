<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    private function buatPengguna(array $data = []): User
    {
        $user = new User();

        $user->forceFill(array_merge([
            'name' => 'Admin SIMON-GU',
            'username' => 'admin',
            'email' => 'admin@simongu.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'aktif' => true,
        ], $data));

        $user->save();

        return $user;
    }

    public function test_admin_berhasil_login_dengan_kredensial_benar(): void
    {
        $this->buatPengguna();

        $response = $this->post('/login', [
            'username' => 'admin',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticated();
    }

    public function test_login_gagal_jika_password_salah(): void
    {
        $this->buatPengguna();

        $response = $this->post('/login', [
            'username' => 'admin',
            'password' => 'salah12345',
        ]);

        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_login_gagal_jika_username_tidak_terdaftar(): void
    {
        $response = $this->post('/login', [
            'username' => 'tidakada',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_login_ditolak_setelah_lima_percobaan_gagal(): void
    {
        $this->buatPengguna();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'username' => 'admin',
                'password' => 'salah12345',
            ]);
        }

        $response = $this->post('/login', [
            'username' => 'admin',
            'password' => 'password123',
        ]);

        $response->assertSessionHas('kunci_detik');
        $this->assertGuest();
    }
}
