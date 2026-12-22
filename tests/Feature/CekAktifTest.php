<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CekAktifTest extends TestCase
{
    use RefreshDatabase;

    private function buatPengguna(bool $aktif): User
    {
        $user = new User();

        $user->forceFill([
            'name' => 'Admin SIMON-GU',
            'username' => 'admin',
            'email' => 'admin@simongu.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'aktif' => $aktif,
        ]);

        $user->save();

        return $user;
    }

    public function test_pengguna_aktif_dapat_membuka_dashboard(): void
    {
        $user = $this->buatPengguna(true);

        $response = $this->actingAs($user)->get('/');

        $response->assertOk();
        $this->assertAuthenticatedAs($user);
    }

    public function test_pengguna_nonaktif_dikeluarkan_dari_sistem(): void
    {
        $user = $this->buatPengguna(false);

        $response = $this->actingAs($user)->get('/');

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors([
            'username' => 'Akun Anda dinonaktifkan. Hubungi administrator.',
        ]);

        $this->assertGuest();
    }
}
