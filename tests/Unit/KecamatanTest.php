<?php

namespace Tests\Unit;

use App\Models\Desa;
use App\Models\Kecamatan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KecamatanTest extends TestCase
{
    use RefreshDatabase;

    public function test_relasi_desa_mengembalikan_semua_desa_milik_kecamatan(): void
    {
        $kecamatan = Kecamatan::create([
            'nama_kecamatan' => 'Kecamatan Pengujian',
        ]);

        Desa::create([
            'nama_desa' => 'Desa Pengujian 1',
            'kecamatan_id' => $kecamatan->id,
        ]);

        Desa::create([
            'nama_desa' => 'Desa Pengujian 2',
            'kecamatan_id' => $kecamatan->id,
        ]);

        $kecamatanLain = Kecamatan::create([
            'nama_kecamatan' => 'Kecamatan Lain',
        ]);

        Desa::create([
            'nama_desa' => 'Desa Kecamatan Lain',
            'kecamatan_id' => $kecamatanLain->id,
        ]);

        $hasil = $kecamatan->desa;

        $this->assertCount(2, $hasil);
        $this->assertTrue($hasil->contains('nama_desa', 'Desa Pengujian 1'));
        $this->assertTrue($hasil->contains('nama_desa', 'Desa Pengujian 2'));
        $this->assertFalse($hasil->contains('nama_desa', 'Desa Kecamatan Lain'));
    }
}
