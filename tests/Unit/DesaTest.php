<?php

namespace Tests\Unit;

use App\Models\Desa;
use App\Models\Kecamatan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DesaTest extends TestCase
{
    use RefreshDatabase;

    public function test_relasi_kecamatan_mengembalikan_kecamatan_yang_benar(): void
    {
        $kecamatan = Kecamatan::create([
            'nama_kecamatan' => 'Kecamatan Pengujian',
        ]);

        $desa = Desa::create([
            'nama_desa' => 'Desa Pengujian',
            'kecamatan_id' => $kecamatan->id,
        ]);

        $this->assertInstanceOf(Kecamatan::class, $desa->kecamatan);
        $this->assertEquals($kecamatan->id, $desa->kecamatan->id);
        $this->assertEquals(
            'Kecamatan Pengujian',
            $desa->kecamatan->nama_kecamatan
        );
    }
}
