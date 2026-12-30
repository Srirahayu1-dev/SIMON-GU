<?php

namespace App\Console\Commands;

use App\Models\Kecamatan;
use App\Models\StatusGu;
use App\Models\User;
use Database\Seeders\WilayahSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

// Penyiapan server, aman dijalankan pada setiap deploy:
// hanya menambah yang belum ada, tidak pernah menghapus atau mengubah data lama.
class SiapkanSimonGu extends Command
{
    protected $signature = 'simon:siapkan';

    protected $description = 'Menjalankan migrasi, mengisi data referensi, dan membuat admin pertama';

    public function handle(): int
    {
        if ($this->call('migrate', ['--force' => true]) !== self::SUCCESS) {
            return self::FAILURE;
        }

        DB::transaction(function () {
            foreach (['Terdaftar', 'Pengukuran lapangan', 'Penggambaran', 'Pemeriksaan',
                      'Selesai', 'Sudah di-scan', 'Diarsipkan'] as $i => $nama) {
                StatusGu::firstOrCreate(['urutan' => $i + 1], ['nama_status' => $nama]);
            }

            if (! Kecamatan::exists()) {
                $this->call('db:seed', ['--class' => WilayahSeeder::class, '--force' => true]);
            }
        });

        // Impor data dijalankan sekali saja (tercatat di tabel migrations), setelah data referensi ada
        if ($this->call('migrate', ['--path' => 'database/data-migrations', '--force' => true]) !== self::SUCCESS) {
            return self::FAILURE;
        }

        return $this->buatAdmin();
    }

    // Admin dibuat hanya kalau belum ada admin sama sekali. Nilai variabel tidak pernah dicetak.
    private function buatAdmin(): int
    {
        if (User::where('role', 'admin')->exists()) {
            $this->info('Akun admin sudah ada, tidak diubah.');

            return self::SUCCESS;
        }

        $username = strtolower(trim((string) getenv('ADMIN_USERNAME')));
        $password = (string) getenv('ADMIN_PASSWORD');

        if (! preg_match('/^[a-z0-9_-]{3,30}$/', $username) || strlen($password) < 8) {
            $this->error('ADMIN_USERNAME (3-30 huruf, angka, - atau _) dan ADMIN_PASSWORD (minimal 8 karakter) belum valid.');

            return self::FAILURE;
        }

        (new User)->forceFill([
            'name' => 'Administrator',
            'username' => $username,
            'email' => $username.'@simongu.test',
            'password' => $password, // di-hash otomatis oleh cast "hashed" pada model User
            'role' => 'admin',
            'aktif' => true,
        ])->save();

        $this->info('Akun admin dibuat.');

        return self::SUCCESS;
    }
}
