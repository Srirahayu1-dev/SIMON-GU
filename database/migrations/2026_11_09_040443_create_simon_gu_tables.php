<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah kolom pada tabel users bawaan Laravel
        Schema::table('users', function (Blueprint $t) {
            $t->string('username')->nullable()->unique()->after('name');
            $t->enum('role', ['admin', 'ukur', 'arsip', 'pimpinan'])->default('ukur')->after('password');
        });

        Schema::create('kecamatan', function (Blueprint $t) {
            $t->id();
            $t->string('nama_kecamatan');
        });

        Schema::create('desa', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kecamatan_id')->constrained('kecamatan')->cascadeOnDelete();
            $t->string('nama_desa');
        });

        Schema::create('status_gu', function (Blueprint $t) {
            $t->id();
            $t->string('nama_status');
            $t->unsignedTinyInteger('urutan')->unique();
        });

        Schema::create('gambar_ukur', function (Blueprint $t) {
            $t->id();
            $t->string('nomor_gu')->unique();
            $t->string('nomor_berkas');
            $t->string('nama_pemohon');
            $t->foreignId('desa_id')->constrained('desa');
            $t->date('tanggal_ukur');
            $t->foreignId('petugas_ukur_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('status_id')->constrained('status_gu');
            $t->date('tanggal_status_terakhir');
            $t->text('keterangan')->nullable();
            $t->timestamps();
        });

        Schema::create('riwayat_status', function (Blueprint $t) {
            $t->id();
            $t->foreignId('gu_id')->constrained('gambar_ukur')->cascadeOnDelete();
            $t->foreignId('status_lama_id')->nullable()->constrained('status_gu');
            $t->foreignId('status_baru_id')->constrained('status_gu');
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('catatan')->nullable();
            $t->dateTime('waktu_perubahan');
        });

        Schema::create('arsip_scan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('gu_id')->unique()->constrained('gambar_ukur')->cascadeOnDelete();
            $t->boolean('sudah_scan')->default(false);
            $t->date('tanggal_scan')->nullable();
            $t->foreignId('petugas_scan_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('lokasi_arsip')->nullable();
            $t->string('file_scan')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_scan');
        Schema::dropIfExists('riwayat_status');
        Schema::dropIfExists('gambar_ukur');
        Schema::dropIfExists('status_gu');
        Schema::dropIfExists('desa');
        Schema::dropIfExists('kecamatan');
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn(['username', 'role']);
        });
    }
};