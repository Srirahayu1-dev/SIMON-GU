<?php

namespace Tests\Feature;

use App\Models\ArsipScan;
use App\Models\Desa;
use App\Models\GambarUkur;
use App\Models\Kecamatan;
use App\Models\StatusGu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArsipIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private function buatPetugasArsip(): User
    {
        $user = new User();

        $user->forceFill([
            'name' => 'Petugas Arsip',
            'username' => 'petugasarsip',
            'email' => 'arsip@simongu.test',
            'password' => Hash::make('password123'),
            'role' => 'arsip',
            'aktif' => true,
        ]);

        $user->save();

        return $user;
    }

    private function buatDataGU(int $urutanStatus = 5): array
    {
        $kecamatan = Kecamatan::create([
            'nama_kecamatan' => 'Kecamatan Pengujian',
        ]);

        $desa = Desa::create([
            'kecamatan_id' => $kecamatan->id,
            'nama_desa' => 'Desa Pengujian',
        ]);

        $status = [];

        foreach ([4, 5, 6, 7] as $urutan) {
            $status[$urutan] = StatusGu::create([
                'nama_status' => 'Status ' . $urutan,
                'urutan' => $urutan,
            ]);
        }

        $gu = GambarUkur::create([
            'nomor_gu' => 'GU-ARSIP-001',
            'nomor_berkas' => 'BKS-ARSIP-001',
            'nama_pemohon' => 'Pemohon Pengujian',
            'desa_id' => $desa->id,
            'tanggal_ukur' => now()->toDateString(),
            'status_id' => $status[$urutanStatus]->id,
            'tanggal_status_terakhir' => now()->toDateString(),
        ]);

        return [
            'gu' => $gu,
            'status' => $status,
        ];
    }

    public function test_petugas_arsip_berhasil_scan_gu_dan_menyimpan_pdf(): void
    {
        Storage::fake('local');
        config(['filesystems.default' => 'local']);

        $petugas = $this->buatPetugasArsip();
        $data = $this->buatDataGU(5);

        $gu = $data['gu'];
        $statusSelesai = $data['status'][5];
        $statusScan = $data['status'][6];

        $berkas = UploadedFile::fake()->create(
            'hasil-scan.pdf',
            100,
            'application/pdf'
        );

        $this->actingAs($petugas)
            ->post(route('arsip.scan', $gu->id), [
                'berkas' => $berkas,
            ])
            ->assertSessionHas('ok');

        // Memastikan status GU berubah menjadi urutan 6.
        $this->assertDatabaseHas('gambar_ukur', [
            'id' => $gu->id,
            'status_id' => $statusScan->id,
        ]);

        // Memastikan data scan tersimpan.
        $this->assertDatabaseHas('arsip_scan', [
            'gu_id' => $gu->id,
            'sudah_scan' => true,
            'petugas_scan_id' => $petugas->id,
        ]);

        $arsip = ArsipScan::where('gu_id', $gu->id)->firstOrFail();

        // Memastikan tanggal scan tersimpan.
        $this->assertEquals(
            now()->toDateString(),
            $arsip->tanggal_scan->toDateString()
        );

        // Memastikan file PDF benar-benar tersimpan.
        Storage::disk('local')->assertExists($arsip->file_scan);

        // Memastikan riwayat perubahan status tercatat.
        $this->assertDatabaseHas('riwayat_status', [
            'gu_id' => $gu->id,
            'status_lama_id' => $statusSelesai->id,
            'status_baru_id' => $statusScan->id,
            'user_id' => $petugas->id,
        ]);
    }

    public function test_scan_gu_ditolak_jika_status_bukan_selesai(): void
    {
        Storage::fake('local');
        config(['filesystems.default' => 'local']);

        $petugas = $this->buatPetugasArsip();
        $data = $this->buatDataGU(4);

        $gu = $data['gu'];

        $berkas = UploadedFile::fake()->create(
            'hasil-scan.pdf',
            100,
            'application/pdf'
        );

        $this->actingAs($petugas)
            ->post(route('arsip.scan', $gu->id), [
                'berkas' => $berkas,
            ])
            ->assertSessionHasErrors('gu');

        // Status GU tidak berubah.
        $this->assertDatabaseHas('gambar_ukur', [
            'id' => $gu->id,
            'status_id' => $data['status'][4]->id,
        ]);

        // Data scan tidak boleh tersimpan.
        $this->assertDatabaseMissing('arsip_scan', [
            'gu_id' => $gu->id,
        ]);

        // Tidak boleh ada riwayat perubahan status.
        $this->assertDatabaseMissing('riwayat_status', [
            'gu_id' => $gu->id,
        ]);
    }

    public function test_scan_gu_ditolak_jika_berkas_bukan_pdf(): void
    {
        Storage::fake('local');
        config(['filesystems.default' => 'local']);

        $petugas = $this->buatPetugasArsip();
        $data = $this->buatDataGU(5);

        $gu = $data['gu'];

        $berkas = UploadedFile::fake()->create(
            'dokumen.jpg',
            100,
            'image/jpeg'
        );

        $this->actingAs($petugas)
            ->post(route('arsip.scan', $gu->id), [
                'berkas' => $berkas,
            ])
            ->assertSessionHasErrors('berkas');

        // Status GU tetap pada urutan 5.
        $this->assertDatabaseHas('gambar_ukur', [
            'id' => $gu->id,
            'status_id' => $data['status'][5]->id,
        ]);

        // Data scan tidak tersimpan.
        $this->assertDatabaseMissing('arsip_scan', [
            'gu_id' => $gu->id,
        ]);
    }

    public function test_petugas_arsip_berhasil_menyimpan_lokasi_arsip(): void
    {
        $petugas = $this->buatPetugasArsip();
        $data = $this->buatDataGU(6);

        $gu = $data['gu'];

        $statusScan = $data['status'][6];
        $statusArsip = $data['status'][7];

        $this->actingAs($petugas)
            ->post(route('arsip.simpan', $gu->id), [
                'lokasi_arsip' => 'Lemari A Rak 02',
            ])
            ->assertSessionHas('ok');

        // Memastikan status GU berubah menjadi urutan 7.
        $this->assertDatabaseHas('gambar_ukur', [
            'id' => $gu->id,
            'status_id' => $statusArsip->id,
        ]);

        // Memastikan lokasi arsip tersimpan.
        $this->assertDatabaseHas('arsip_scan', [
            'gu_id' => $gu->id,
            'lokasi_arsip' => 'Lemari A Rak 02',
        ]);

        // Memastikan riwayat perubahan status tercatat.
        $this->assertDatabaseHas('riwayat_status', [
            'gu_id' => $gu->id,
            'status_lama_id' => $statusScan->id,
            'status_baru_id' => $statusArsip->id,
            'user_id' => $petugas->id,
            'catatan' => 'Lokasi: Lemari A Rak 02',
        ]);
    }

    public function test_penyimpanan_lokasi_arsip_ditolak_jika_belum_scan(): void
    {
        $petugas = $this->buatPetugasArsip();
        $data = $this->buatDataGU(5);

        $gu = $data['gu'];

        $this->actingAs($petugas)
            ->post(route('arsip.simpan', $gu->id), [
                'lokasi_arsip' => 'Lemari A Rak 02',
            ])
            ->assertSessionHasErrors('gu');

        // Status GU tetap.
        $this->assertDatabaseHas('gambar_ukur', [
            'id' => $gu->id,
            'status_id' => $data['status'][5]->id,
        ]);

        // Data lokasi arsip tidak tersimpan.
        $this->assertDatabaseMissing('arsip_scan', [
            'gu_id' => $gu->id,
        ]);

        // Tidak ada riwayat perubahan status.
        $this->assertDatabaseMissing('riwayat_status', [
            'gu_id' => $gu->id,
        ]);
    }
}
