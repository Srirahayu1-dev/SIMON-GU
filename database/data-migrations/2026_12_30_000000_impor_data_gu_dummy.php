<?php

use App\Models\ArsipScan;
use App\Models\Desa;
use App\Models\GambarUkur;
use App\Models\StatusGu;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Impor 100 data GU dummy. Dijalankan sekali oleh `simon:siapkan`, setelah data referensi terisi.
// Nomor GU yang sudah ada (termasuk yang sudah dihapus) dilewati dan tidak diubah.
return new class extends Migration
{
    public function up(): void
    {
        $baris = array_map(
            fn ($b) => str_getcsv($b, ',', '"', ''),
            file(database_path('data/gu_dummy_2026.csv'), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES)
        );
        $judul = array_shift($baris);
        $data = array_map(fn ($b) => array_combine($judul, $b), $baris);
        $nomor = array_column($data, 'nomor_gu');

        if (count($data) !== 100 || count(array_unique($nomor)) !== 100) {
            throw new RuntimeException('Berkas data harus berisi tepat 100 nomor GU yang berbeda.');
        }

        DB::transaction(function () use ($data, $nomor) {
            $status = StatusGu::all()->keyBy('nama_status');
            $masuk = 0;

            foreach ($data as $d) {
                if (GambarUkur::withTrashed()->where('nomor_gu', $d['nomor_gu'])->exists()) {
                    continue;
                }

                // sole() gagal kalau desa tidak ditemukan atau ganda
                $desa = Desa::where('nama_desa', $d['desa'])
                    ->whereHas('kecamatan', fn ($q) => $q->where('nama_kecamatan', $d['kecamatan']))
                    ->sole();
                $tahap = $status[$d['status']] ?? throw new RuntimeException('Status tidak dikenal: '.$d['status']);

                $gu = GambarUkur::create([
                    'nomor_gu' => $d['nomor_gu'],
                    'nomor_berkas' => $d['nomor_berkas'],
                    'nama_pemohon' => $d['nama_pemohon'],
                    'desa_id' => $desa->id,
                    'tanggal_ukur' => $d['tanggal_ukur'],
                    'status_id' => $tahap->id,
                    'tanggal_status_terakhir' => $d['tanggal_status_terakhir'],
                    'keterangan' => $d['keterangan'] ?: null,
                ]);

                // Urutan 6 dan 7: "Sudah di-scan" dan "Diarsipkan"
                if ($tahap->urutan >= 6) {
                    ArsipScan::create([
                        'gu_id' => $gu->id,
                        'sudah_scan' => true,
                        'lokasi_arsip' => $d['lokasi_arsip'] ?: null,
                    ]);
                }

                $masuk++;
            }

            $ada = GambarUkur::withTrashed()->whereIn('nomor_gu', $nomor)->count();
            if ($ada !== 100) {
                throw new RuntimeException("Seharusnya 100 nomor GU, ditemukan $ada. Impor dibatalkan.");
            }

            echo "Impor GU: $masuk ditambahkan, ".(100 - $masuk)." dilewati karena sudah ada, $ada dari 100 nomor tersedia, "
                .GambarUkur::count()." GU aktif seluruhnya.\n";
        });
    }

    // Sengaja kosong: rollback tidak boleh menghapus data
    public function down(): void {}
};
