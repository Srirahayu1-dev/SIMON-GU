<?php

namespace Tests\Unit;

use App\Models\ArsipScan;
use App\Models\Desa;
use App\Models\GambarUkur;
use App\Models\Kecamatan;
use App\Models\StatusGu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ArsipScanTest extends TestCase
{
    use RefreshDatabase;

    public function test_sudah_scan_dikonversi_menjadi_boolean(): void
    {
        $gu = $this->buatGambarUkur();

        $arsip = ArsipScan::create([
            'gu_id' => $gu->id,
            'sudah_scan' => 1,
        ]);

        $this->assertIsBool($arsip->fresh()->sudah_scan);
        $this->assertTrue($arsip->fresh()->sudah_scan);
    }

    public function test_tanggal_scan_dikonversi_menjadi_date(): void
    {
        $gu = $this->buatGambarUkur();

        $arsip = ArsipScan::create([
            'gu_id' => $gu->id,
            'tanggal_scan' => '2026-12-11',
        ]);

        $this->assertInstanceOf(
            Carbon::class,
            $arsip->fresh()->tanggal_scan
        );

        $this->assertEquals(
            '2026-12-11',
            $arsip->fresh()->tanggal_scan->toDateString()
        );
    }

    private function buatGambarUkur(): GambarUkur
    {
        $kecamatan = Kecamatan::create([
            'nama_kecamatan' => 'Kecamatan Pengujian',
        ]);

        $desa = Desa::create([
            'nama_desa' => 'Desa Pengujian',
            'kecamatan_id' => $kecamatan->id,
        ]);

        $status = StatusGu::create([
            'nama_status' => 'Dalam Proses',
            'urutan' => 2,
        ]);

        return GambarUkur::create([
            'nomor_gu' => 'GU-' . uniqid(),
            'nomor_berkas' => 'BKS-' . uniqid(),
            'nama_pemohon' => 'Pengujian Arsip',
            'desa_id' => $desa->id,
            'tanggal_ukur' => now()->toDateString(),
            'status_id' => $status->id,
            'tanggal_status_terakhir' => now()->toDateString(),
        ]);
    }
}
