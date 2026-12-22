<?php

namespace Tests\Feature;

use App\Models\Desa;
use App\Models\GambarUkur;
use App\Models\Kecamatan;
use App\Models\RiwayatStatus;
use App\Models\StatusGu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
use Carbon\Carbon;

class GambarUkurStatusIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private function buatPetugas(): User
    {
        $user = new User();

        $user->forceFill([
            'name' => 'Petugas Ukur',
            'username' => 'petugas',
            'email' => 'petugas@simongu.test',
            'password' => Hash::make('password123'),
            'role' => 'ukur',
            'aktif' => true,
        ]);

        $user->save();

        return $user;
    }

    private function buatGU(): array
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

        $statusBaru = StatusGu::create([
            'nama_status' => 'Status Berikutnya',
            'urutan' => 2,
        ]);

        $statusMelebihiBatas = StatusGu::create([
            'nama_status' => 'Status Melebihi Batas',
            'urutan' => 6,
        ]);

        $gu = GambarUkur::create([
            'nomor_gu' => 'GU-TEST-001',
            'nomor_berkas' => 'BKS-TEST-001',
            'nama_pemohon' => 'Pemohon Pengujian',
            'desa_id' => $desa->id,
            'tanggal_ukur' => now()->toDateString(),
            'status_id' => $statusAwal->id,
            'tanggal_status_terakhir' => now()->toDateString(),
        ]);

        return [
            'gu' => $gu,
            'statusAwal' => $statusAwal,
            'statusBaru' => $statusBaru,
            'statusMelebihiBatas' => $statusMelebihiBatas,
        ];
    }

    public function test_petugas_berhasil_mengubah_status_dan_mencatat_riwayat(): void
    {
        $petugas = $this->buatPetugas();

        $data = $this->buatGU();

        $gu = $data['gu'];
        $statusAwal = $data['statusAwal'];
        $statusBaru = $data['statusBaru'];

        $this->actingAs($petugas)
            ->post(route('gu.status', $gu->id), [
                'status_id' => $statusBaru->id,
                'catatan' => 'Status berhasil diperbarui.',
            ])
            ->assertSessionHas('ok');

        // Memastikan status GU berhasil diperbarui.
        $this->assertDatabaseHas('gambar_ukur', [
            'id' => $gu->id,
            'status_id' => $statusBaru->id,
        ]);

        // Memastikan tanggal status terakhir diperbarui.
        $this->assertEquals(
            now()->toDateString(),
            Carbon::parse(
                $gu->fresh()->tanggal_status_terakhir
            )->toDateString()
        );

        // Memastikan riwayat perubahan status tersimpan.
        $this->assertDatabaseHas('riwayat_status', [
            'gu_id' => $gu->id,
            'status_lama_id' => $statusAwal->id,
            'status_baru_id' => $statusBaru->id,
            'user_id' => $petugas->id,
            'catatan' => 'Status berhasil diperbarui.',
        ]);
    }

    public function test_perubahan_ke_status_yang_lebih_rendah_ditolak(): void
    {
        $petugas = $this->buatPetugas();

        $data = $this->buatGU();

        $gu = $data['gu'];
        $statusAwal = $data['statusAwal'];
        $statusBaru = $data['statusBaru'];

        // Pindahkan GU terlebih dahulu ke status dengan urutan lebih tinggi.
        $gu->update([
            'status_id' => $statusBaru->id,
        ]);

        // Petugas mencoba mengembalikan ke status dengan urutan lebih rendah.
        $this->actingAs($petugas)
            ->post(route('gu.status', $gu->id), [
                'status_id' => $statusAwal->id,
                'catatan' => 'Percobaan mundur status.',
            ])
            ->assertSessionHasErrors('status_id');

        // Memastikan status GU tidak berubah.
        $this->assertDatabaseHas('gambar_ukur', [
            'id' => $gu->id,
            'status_id' => $statusBaru->id,
        ]);
    }

    public function test_petugas_tidak_boleh_mengubah_status_melebihi_batasnya(): void
    {
        $petugas = $this->buatPetugas();

        $data = $this->buatGU();

        $gu = $data['gu'];
        $statusAwal = $data['statusAwal'];
        $statusMelebihiBatas = $data['statusMelebihiBatas'];

        // Petugas ukur hanya diperbolehkan sampai urutan status 5.
        $this->actingAs($petugas)
            ->post(route('gu.status', $gu->id), [
                'status_id' => $statusMelebihiBatas->id,
                'catatan' => 'Percobaan melewati batas status.',
            ])
            ->assertSessionHasErrors('status_id');

        // Memastikan status GU tetap pada status awal.
        $this->assertDatabaseHas('gambar_ukur', [
            'id' => $gu->id,
            'status_id' => $statusAwal->id,
        ]);

        // Memastikan tidak ada riwayat perubahan yang tercatat.
        $this->assertDatabaseMissing('riwayat_status', [
            'gu_id' => $gu->id,
            'status_baru_id' => $statusMelebihiBatas->id,
        ]);
    }
}
