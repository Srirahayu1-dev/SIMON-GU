<?php

namespace Database\Seeders;

use App\Models\ArsipScan;
use App\Models\Desa;
use App\Models\GambarUkur;
use App\Models\RiwayatStatus;
use App\Models\StatusGu;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(42); // agar data dummy sama setiap kali seeding

        // 1. Pengguna (password semua: password123)
        foreach ([
            ['Administrator',       'admin',    'admin'],
            ['Andi (Petugas Ukur)', 'andi',     'ukur'],
            ['Rudi (Petugas Ukur)', 'rudi',     'ukur'],
            ['Sari (Petugas Arsip)', 'sari',    'arsip'],
            ['Kepala Seksi',        'pimpinan', 'pimpinan'],
        ] as [$nama, $username, $role]) {
            User::forceCreate([
                'name' => $nama,
                'username' => $username,
                'email' => $username . '@simongu.test',
                'password' => Hash::make('password123'),
                'role' => $role,
            ]);
        }

        // 2. Status GU (urutan 1-7)
        foreach (['Terdaftar', 'Pengukuran lapangan', 'Penggambaran', 'Pemeriksaan',
                  'Selesai', 'Sudah di-scan', 'Diarsipkan'] as $i => $nama) {
            StatusGu::create(['nama_status' => $nama, 'urutan' => $i + 1]);
        }

        // 3. Kecamatan dan desa Kabupaten Majalengka (26 kecamatan, 343 desa/kelurahan)
        $this->call(WilayahSeeder::class);

        // 4. Data GU dummy (30 baris) lengkap dengan riwayat dan arsip
        $pemohon = ['Budi Santoso', 'Siti Aminah', 'Asep Rahmat', 'Dewi Lestari', 'Ujang Sudrajat',
                    'Rina Marlina', 'Cecep Hidayat', 'Ani Suryani', 'Dedi Kurniawan', 'Yanti Nuraeni',
                    'Eko Prasetyo', 'Lilis Suryati', 'Agus Salim', 'Neneng Hasanah', 'Tatang Sutisna'];
        $statusIds = StatusGu::orderBy('urutan')->pluck('id')->all();
        $desaIds = Desa::pluck('id')->all();
        $petugas = User::where('role', 'ukur')->pluck('id')->all();
        $petugasScan = User::where('role', 'arsip')->value('id');

        for ($i = 1; $i <= 30; $i++) {
            $idx = $i % 7; // 0..6 -> tahap saat ini
            $terakhir = now()->subDays(mt_rand(1, 30));
            $petugasId = $petugas[array_rand($petugas)];

            $gu = GambarUkur::create([
                'nomor_gu' => sprintf('%03d/2026', 100 + $i),
                'nomor_berkas' => sprintf('BK-2026-%04d', 300 + $i * 7),
                'nama_pemohon' => $pemohon[($i - 1) % count($pemohon)],
                'desa_id' => $desaIds[array_rand($desaIds)],
                'tanggal_ukur' => now()->subDays(60 - $i)->toDateString(),
                'petugas_ukur_id' => $petugasId,
                'status_id' => $statusIds[$idx],
                'tanggal_status_terakhir' => $terakhir->toDateString(),
            ]);

            for ($k = 1; $k <= $idx; $k++) {
                RiwayatStatus::create([
                    'gu_id' => $gu->id,
                    'status_lama_id' => $statusIds[$k - 1],
                    'status_baru_id' => $statusIds[$k],
                    'user_id' => $k >= 5 ? $petugasScan : $petugasId,
                    'catatan' => null,
                    'waktu_perubahan' => $terakhir->copy()->subDays(($idx - $k) * 3),
                ]);
            }

            if ($idx >= 5) {
                ArsipScan::create([
                    'gu_id' => $gu->id,
                    'sudah_scan' => true,
                    'tanggal_scan' => $terakhir->toDateString(),
                    'petugas_scan_id' => $petugasScan,
                    'lokasi_arsip' => $idx === 6 ? 'Lemari ' . mt_rand(1, 3) . ' / Rak ' . mt_rand(1, 4) : null,
                ]);
            }
        }
    }
}