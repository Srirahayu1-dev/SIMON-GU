<?php

namespace Tests\Unit;

use App\Models\GambarUkur;
use App\Models\RiwayatStatus;
use App\Models\StatusGu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RiwayatStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_relasi_status_lama_dapat_diakses(): void
    {
        $statusLama = StatusGu::create([
            'nama_status' => 'Tahap Awal',
            'urutan' => 1,
        ]);

        $statusBaru = StatusGu::create([
            'nama_status' => 'Tahap Proses',
            'urutan' => 2,
        ]);

        $gu = $this->buatGambarUkur($statusBaru->id);

        $riwayat = RiwayatStatus::create([
            'gu_id' => $gu->id,
            'status_lama_id' => $statusLama->id,
            'status_baru_id' => $statusBaru->id,
            'user_id' => null,
            'waktu_perubahan' => now(),
        ]);

        $this->assertEquals(
            $statusLama->id,
            $riwayat->statusLama->id
        );
    }

    public function test_relasi_status_baru_dapat_diakses(): void
    {
        $statusLama = StatusGu::create([
            'nama_status' => 'Tahap Awal',
            'urutan' => 1,
        ]);

        $statusBaru = StatusGu::create([
            'nama_status' => 'Tahap Proses',
            'urutan' => 2,
        ]);

        $gu = $this->buatGambarUkur($statusBaru->id);

        $riwayat = RiwayatStatus::create([
            'gu_id' => $gu->id,
            'status_lama_id' => $statusLama->id,
            'status_baru_id' => $statusBaru->id,
            'user_id' => null,
            'waktu_perubahan' => now(),
        ]);

        $this->assertEquals(
            $statusBaru->id,
            $riwayat->statusBaru->id
        );
    }

    public function test_relasi_user_dapat_diakses(): void
    {
        $statusLama = StatusGu::create([
            'nama_status' => 'Tahap Awal',
            'urutan' => 1,
        ]);

        $statusBaru = StatusGu::create([
            'nama_status' => 'Tahap Proses',
            'urutan' => 2,
        ]);

        $user = User::create([
            'name' => 'Admin Pengujian',
            'email' => 'adminpengujian@example.com',
            'password' => bcrypt('password123'),
        ]);

        $gu = $this->buatGambarUkur($statusBaru->id);

        $riwayat = RiwayatStatus::create([
            'gu_id' => $gu->id,
            'status_lama_id' => $statusLama->id,
            'status_baru_id' => $statusBaru->id,
            'user_id' => $user->id,
            'waktu_perubahan' => now(),
        ]);

        $this->assertEquals(
            $user->id,
            $riwayat->user->id
        );
    }

    public function test_waktu_perubahan_dikonversi_menjadi_datetime(): void
    {
        $statusLama = StatusGu::create([
            'nama_status' => 'Tahap Awal',
            'urutan' => 1,
        ]);

        $statusBaru = StatusGu::create([
            'nama_status' => 'Tahap Proses',
            'urutan' => 2,
        ]);

        $gu = $this->buatGambarUkur($statusBaru->id);

        $riwayat = RiwayatStatus::create([
            'gu_id' => $gu->id,
            'status_lama_id' => $statusLama->id,
            'status_baru_id' => $statusBaru->id,
            'user_id' => null,
            'waktu_perubahan' => now(),
        ]);

        $this->assertInstanceOf(
            \Illuminate\Support\Carbon::class,
            $riwayat->waktu_perubahan
        );
    }

    private function buatGambarUkur(int $statusId): GambarUkur
    {
        return GambarUkur::create([
            'nomor_gu' => 'GU-' . uniqid(),
            'nomor_berkas' => 'BKS-' . uniqid(),
            'nama_pemohon' => 'Pengujian Riwayat',
            'desa_id' => $this->buatDesa(),
            'tanggal_ukur' => now()->toDateString(),
            'status_id' => $statusId,
            'tanggal_status_terakhir' => now()->toDateString(),
        ]);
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
