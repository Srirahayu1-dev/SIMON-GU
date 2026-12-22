<?php

namespace Tests\Unit;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserTest extends TestCase
{
    public function test_fillable_hanya_mengizinkan_atribut_yang_ditentukan(): void
    {
        $user = new User();

        $user->fill([
            'name' => 'Admin Pengujian',
            'email' => 'admin@test.com',
            'password' => 'password123',
            'role' => 'admin',
            'aktif' => false,
        ]);

        $this->assertEquals('Admin Pengujian', $user->name);
        $this->assertEquals('admin@test.com', $user->email);
        $this->assertArrayNotHasKey('role', $user->getAttributes());
        $this->assertArrayNotHasKey('aktif', $user->getAttributes());
    }

    public function test_password_dan_remember_token_disembunyikan_dari_array(): void
    {
        $user = new User();

        $user->forceFill([
            'name' => 'Admin Pengujian',
            'email' => 'admin@test.com',
            'password' => 'password-rahasia',
            'remember_token' => 'token-rahasia',
        ]);

        $data = $user->toArray();

        $this->assertArrayHasKey('name', $data);
        $this->assertArrayHasKey('email', $data);
        $this->assertArrayNotHasKey('password', $data);
        $this->assertArrayNotHasKey('remember_token', $data);
    }

    public function test_email_verified_at_dikonversi_menjadi_datetime(): void
    {
        $user = new User();

        $user->email_verified_at = '2026-12-11 08:00:00';

        $this->assertInstanceOf(
            \Illuminate\Support\Carbon::class,
            $user->email_verified_at
        );
    }

    public function test_password_otomatis_di_hash(): void
    {
        $user = new User();

        $user->password = 'password123';

        $this->assertNotEquals('password123', $user->password);
        $this->assertTrue(
            Hash::check('password123', $user->password)
        );
    }
}
