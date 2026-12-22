<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Kecamatan;
use App\Models\Desa;
use App\Models\StatusGu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class GambarUkurIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private function buatPetugas(): User
    {
        $user = new User();

        $user->forceFill([
            'name' => 'Petugas Ukur',
            'username' => 'petugas_integrasi',
            'email' => 'petugas@simongu.test',
            'password' => Hash::make('password123'),
            'role' => 'ukur',
            'aktif' => true,
        ]);

        $user->save();

        return $user;
    }

    private function buatDataPendukung(): Desa
    {
        $kecamatan = Kecamatan::create([
            'nama_kecamatan' => 'Kecamatan Pengujian',
        ]);

        $desa = Desa::create([
            'kecamatan_id' => $kecamatan->id,
            'nama_desa' => 'Desa Pengujian',
        ]);

        StatusGu::create([
            'nama_status' => 'Pendaftaran GU',
            'urutan' => 1,
        ]);

        return $desa;
    }

    public function test_petugas_berhasil_menyimpan_gu_dan_riwayat_status_awal(): void
    {
        $petugas = $this->buatPetugas();
        $desa = $this->buatDataPendukung();

        $response = $this->actingAs($petugas)->post(route('gu.store'), [
            'nomor_gu' => '001/2026',
            'nomor_berkas' => 'BKS-001',
            'nama_pemohon' => 'Budi Pengujian',
            'desa_id' => $desa->id,
            'tanggal_ukur' => now()->subDay()->toDateString(),
            'keterangan' => 'Data pengujian integrasi',
        ]);

        $response->assertRedirect(route('gu.index'));

        $this->assertDatabaseHas('gambar_ukur', [
            'nomor_gu' => '001/2026',
            'nomor_berkas' => 'BKS-001',
            'nama_pemohon' => 'Budi Pengujian',
            'desa_id' => $desa->id,
            'petugas_ukur_id' => $petugas->id,
            'status_id' => 1,
        ]);

        $gu = \App\Models\GambarUkur::where(
            'nomor_gu',
            '001/2026'
        )->firstOrFail();

        $this->assertDatabaseHas('riwayat_status', [
            'gu_id' => $gu->id,
            'status_lama_id' => null,
            'status_baru_id' => 1,
            'user_id' => $petugas->id,
            'catatan' => 'GU didaftarkan',
        ]);
    }

    public function test_gu_tidak_disimpan_jika_nomor_gu_tidak_valid(): void
    {
        $petugas = $this->buatPetugas();
        $desa = $this->buatDataPendukung();

        $response = $this->actingAs($petugas)->post(route('gu.store'), [
            'nomor_gu' => 'NOMOR-SALAH',
            'nomor_berkas' => 'BKS-002',
            'nama_pemohon' => 'Budi Pengujian',
            'desa_id' => $desa->id,
            'tanggal_ukur' => now()->subDay()->toDateString(),
            'keterangan' => 'Pengujian validasi',
        ]);

        $response->assertSessionHasErrors('nomor_gu');

        $this->assertDatabaseMissing('gambar_ukur', [
            'nomor_berkas' => 'BKS-002',
        ]);

        $this->assertDatabaseCount('riwayat_status', 0);
    }
}
