<?php

namespace Tests\Feature;

use App\Models\Desa;
use App\Models\GambarUkur;
use App\Models\Kecamatan;
use App\Models\StatusGu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class GambarUkurManagementIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private function buatPengguna(string $role = 'ukur'): User
    {
        $user = new User();

        $user->forceFill([
            'name' => 'Pengguna Pengujian',
            'username' => 'pengguna_' . $role,
            'email' => $role . '@simongu.test',
            'password' => Hash::make('password123'),
            'role' => $role,
            'aktif' => true,
        ]);

        $user->save();

        return $user;
    }

    private function buatDataGU(): array
    {
        $kecamatan = Kecamatan::create([
            'nama_kecamatan' => 'Kecamatan Pengujian',
        ]);

        $desa = Desa::create([
            'kecamatan_id' => $kecamatan->id,
            'nama_desa' => 'Desa Pengujian',
        ]);

        $statusAwal = StatusGu::create([
            'nama_status' => 'Status Awal',
            'urutan' => 1,
        ]);

        $statusKedua = StatusGu::create([
            'nama_status' => 'Status Kedua',
            'urutan' => 2,
        ]);

        $statusKetiga = StatusGu::create([
            'nama_status' => 'Status Ketiga',
            'urutan' => 3,
        ]);

        $gu = GambarUkur::create([
            'nomor_gu' => '123/2026',
            'nomor_berkas' => 'BKS-001',
            'nama_pemohon' => 'Pemohon Lama',
            'desa_id' => $desa->id,
            'tanggal_ukur' => now()->toDateString(),
            'status_id' => $statusKetiga->id,
            'tanggal_status_terakhir' => now()->toDateString(),
            'keterangan' => 'Keterangan lama',
        ]);

        return [
            'gu' => $gu,
            'desa' => $desa,
            'statusAwal' => $statusAwal,
            'statusKedua' => $statusKedua,
            'statusKetiga' => $statusKetiga,
        ];
    }

    public function test_petugas_ukur_berhasil_mengubah_data_gu(): void
    {
        $petugas = $this->buatPengguna('ukur');
        $data = $this->buatDataGU();

        $gu = $data['gu'];
        $desa = $data['desa'];

        $this->actingAs($petugas)
            ->put(route('gu.update', $gu->id), [
                'nomor_gu' => '123/2026',
                'nomor_berkas' => 'BKS-002',
                'nama_pemohon' => 'Pemohon Baru',
                'desa_id' => $desa->id,
                'tanggal_ukur' => now()->toDateString(),
                'keterangan' => 'Keterangan diperbarui',
            ])
            ->assertSessionHas('ok');

        $this->assertDatabaseHas('gambar_ukur', [
            'id' => $gu->id,
            'nomor_gu' => '123/2026',
            'nomor_berkas' => 'BKS-002',
            'nama_pemohon' => 'Pemohon Baru',
            'keterangan' => 'Keterangan diperbarui',
        ]);
    }

    public function test_perubahan_data_gu_ditolak_jika_nomor_gu_tidak_valid(): void
    {
        $petugas = $this->buatPengguna('ukur');
        $data = $this->buatDataGU();

        $gu = $data['gu'];
        $desa = $data['desa'];

        $this->actingAs($petugas)
            ->put(route('gu.update', $gu->id), [
                'nomor_gu' => 'NOMOR-SALAH',
                'nomor_berkas' => 'BKS-002',
                'nama_pemohon' => 'Pemohon Baru',
                'desa_id' => $desa->id,
                'tanggal_ukur' => now()->toDateString(),
                'keterangan' => 'Keterangan baru',
            ])
            ->assertSessionHasErrors(['nomor_gu'], null, 'ubah');

        $this->assertDatabaseHas('gambar_ukur', [
            'id' => $gu->id,
            'nomor_gu' => '123/2026',
            'nama_pemohon' => 'Pemohon Lama',
        ]);
    }

    public function test_admin_berhasil_mundurkan_status_gu_dan_mencatat_riwayat(): void
    {
        $admin = $this->buatPengguna('admin');
        $data = $this->buatDataGU();

        $gu = $data['gu'];
        $statusLama = $data['statusKetiga'];
        $statusTujuan = $data['statusAwal'];

        $this->actingAs($admin)
            ->post(route('gu.mundur', $gu->id), [
                'status_id' => $statusTujuan->id,
                'alasan' => 'Koreksi data pengujian',
            ])
            ->assertSessionHas('ok');

        $this->assertDatabaseHas('gambar_ukur', [
            'id' => $gu->id,
            'status_id' => $statusTujuan->id,
        ]);

        $this->assertDatabaseHas('riwayat_status', [
            'gu_id' => $gu->id,
            'status_lama_id' => $statusLama->id,
            'status_baru_id' => $statusTujuan->id,
            'user_id' => $admin->id,
            'catatan' => 'Dikoreksi mundur: Koreksi data pengujian',
        ]);
    }

    public function test_mundur_status_ditolak_jika_alasan_tidak_diisi(): void
    {
        $admin = $this->buatPengguna('admin');
        $data = $this->buatDataGU();

        $gu = $data['gu'];

        $this->actingAs($admin)
            ->post(route('gu.mundur', $gu->id), [
                'status_id' => $data['statusAwal']->id,
                'alasan' => '',
            ])
            ->assertSessionHasErrors('alasan');

        $this->assertDatabaseHas('gambar_ukur', [
            'id' => $gu->id,
            'status_id' => $data['statusKetiga']->id,
        ]);
    }

    public function test_admin_berhasil_menghapus_gu_dengan_soft_delete(): void
    {
        $admin = $this->buatPengguna('admin');
        $data = $this->buatDataGU();

        $gu = $data['gu'];

        $this->actingAs($admin)
            ->delete(route('gu.destroy', $gu->id), [
                'alasan' => 'Data GU tidak diperlukan',
            ])
            ->assertSessionHas('ok');

        $this->assertSoftDeleted('gambar_ukur', [
            'id' => $gu->id,
        ]);

        $this->assertDatabaseHas('gambar_ukur', [
            'id' => $gu->id,
            'dihapus_oleh' => $admin->id,
            'alasan_hapus' => 'Data GU tidak diperlukan',
        ]);
    }

    public function test_penghapusan_gu_ditolak_jika_alasan_tidak_diisi(): void
    {
        $admin = $this->buatPengguna('admin');
        $data = $this->buatDataGU();

        $gu = $data['gu'];

        $this->actingAs($admin)
            ->delete(route('gu.destroy', $gu->id), [
                'alasan' => '',
            ])
            ->assertSessionHasErrors('alasan');

        $this->assertDatabaseHas('gambar_ukur', [
            'id' => $gu->id,
            'nomor_gu' => '123/2026',
            'deleted_at' => null,
        ]);
    }
}
