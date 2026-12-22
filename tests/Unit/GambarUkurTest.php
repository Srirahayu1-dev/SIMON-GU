<?php

namespace Tests\Unit;

use App\Models\GambarUkur;
use App\Models\StatusGu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GambarUkurTest extends TestCase
{
    use RefreshDatabase;

    public function test_pindah_status_memperbarui_status_dan_mencatat_riwayat(): void
    {
        $statusLama = StatusGu::create([
            'nama_status' => 'Tahap Awal',
            'urutan' => 1,
        ]);

        $statusBaru = StatusGu::create([
            'nama_status' => 'Tahap Proses',
            'urutan' => 2,
        ]);

        $gu = GambarUkur::create([
            'nomor_gu' => 'GU-TEST-001',
            'nomor_berkas' => 'BKS-001',
            'nama_pemohon' => 'Pengujian',
            'desa_id' => $this->buatDesa(),
            'tanggal_ukur' => now()->toDateString(),
            'status_id' => $statusLama->id,
            'tanggal_status_terakhir' => now()->subDays(3)->toDateString(),
        ]);

        $gu->pindahStatus($statusBaru->id, 'Perubahan untuk pengujian');

        $this->assertDatabaseHas('gambar_ukur', [
            'id' => $gu->id,
            'status_id' => $statusBaru->id,
        ]);

        $this->assertEquals(
            now()->toDateString(),
            $gu->fresh()->tanggal_status_terakhir->toDateString()
        );

        $this->assertDatabaseHas('riwayat_status', [
            'gu_id' => $gu->id,
            'status_lama_id' => $statusLama->id,
            'status_baru_id' => $statusBaru->id,
            'catatan' => 'Perubahan untuk pengujian',
        ]);
    }

    public function test_scope_tertunda_hanya_menampilkan_gu_yang_sudah_lama_dan_belum_discan(): void
    {
        $statusProses = StatusGu::create([
            'nama_status' => 'Dalam Proses',
            'urutan' => 2,
        ]);

        $statusScan = StatusGu::create([
            'nama_status' => 'Sudah Scan',
            'urutan' => 6,
        ]);

        $guTertunda = GambarUkur::create([
            'nomor_gu' => 'GU-TERTUNDA',
            'nomor_berkas' => 'BKS-TERTUNDA',
            'nama_pemohon' => 'Pengujian Tertunda',
            'desa_id' => $this->buatDesa(),
            'tanggal_ukur' => now()->toDateString(),
            'status_id' => $statusProses->id,
            'tanggal_status_terakhir' => now()->subDays(20)->toDateString(),
        ]);

        GambarUkur::create([
            'nomor_gu' => 'GU-BELUM-TERTUNDA',
            'nomor_berkas' => 'BKS-BELUM',
            'nama_pemohon' => 'Pengujian Belum Tertunda',
            'desa_id' => $this->buatDesa(),
            'tanggal_ukur' => now()->toDateString(),
            'status_id' => $statusProses->id,
            'tanggal_status_terakhir' => now()->subDays(5)->toDateString(),
        ]);

        GambarUkur::create([
            'nomor_gu' => 'GU-SUDAH-SCAN',
            'nomor_berkas' => 'BKS-SCAN',
            'nama_pemohon' => 'Pengujian Sudah Scan',
            'desa_id' => $this->buatDesa(),
            'tanggal_ukur' => now()->toDateString(),
            'status_id' => $statusScan->id,
            'tanggal_status_terakhir' => now()->subDays(20)->toDateString(),
        ]);

        $hasil = GambarUkur::tertunda()->get();

        $this->assertTrue($hasil->contains('id', $guTertunda->id));
        $this->assertCount(1, $hasil);
    }

    public function test_lama_hari_menghitung_selisih_hari_dari_tanggal_status_terakhir(): void
    {
        $status = StatusGu::create([
            'nama_status' => 'Dalam Proses',
            'urutan' => 2,
        ]);

        $gu = GambarUkur::create([
            'nomor_gu' => 'GU-LAMA-HARI',
            'nomor_berkas' => 'BKS-LAMA-HARI',
            'nama_pemohon' => 'Pengujian Lama Hari',
            'desa_id' => $this->buatDesa(),
            'tanggal_ukur' => now()->toDateString(),
            'status_id' => $status->id,
            'tanggal_status_terakhir' => now()->subDays(14)->toDateString(),
        ]);

        $this->assertEquals(14, $gu->lama_hari);
    }

    private function buatDesa(): int
    {
        $kecamatanId = \DB::table('kecamatan')->insertGetId([
            'nama_kecamatan' => 'Kecamatan Pengujian',
        ]);

        return \DB::table('desa')->insertGetId([
            'kecamatan_id' => $kecamatanId,
            'nama_desa' => 'Desa Pengujian',
        ]);
    }
}
