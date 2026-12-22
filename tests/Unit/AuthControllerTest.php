<?php

namespace Tests\Unit;

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

class AuthControllerTest extends TestCase
{
    public function test_kunci_login_menggabungkan_username_dan_ip(): void
    {
        $controller = new AuthController();

        $request = Request::create(
            '/',
            'POST',
            ['username' => 'ADMIN'],
            [],
            [],
            ['REMOTE_ADDR' => '192.168.1.10']
        );

        $method = new ReflectionMethod(AuthController::class, 'kunci');

        $hasil = $method->invoke($controller, $request);

        $this->assertSame('admin|192.168.1.10', $hasil);
    }

    public function test_kunci_login_mengubah_username_menjadi_huruf_kecil(): void
    {
        $controller = new AuthController();

        $request = Request::create(
            '/',
            'POST',
            ['username' => 'PETUGAS'],
            [],
            [],
            ['REMOTE_ADDR' => '192.168.1.5']
        );

        $method = new ReflectionMethod(AuthController::class, 'kunci');

        $hasil = $method->invoke($controller, $request);

        $this->assertSame('petugas|192.168.1.5', $hasil);
    }
}