<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gambar_ukur', function (Blueprint $t) {
            $t->softDeletes();                                   // kolom deleted_at: GU disembunyikan, bukan dihapus
            $t->foreignId('dihapus_oleh')->nullable()->after('deleted_at')
              ->constrained('users')->nullOnDelete();            // siapa yang menghapus
            $t->string('alasan_hapus', 255)->nullable()->after('dihapus_oleh'); // alasan penghapusan
        });
    }

    public function down(): void
    {
        Schema::table('gambar_ukur', function (Blueprint $t) {
            $t->dropConstrainedForeignId('dihapus_oleh');
            $t->dropColumn('alasan_hapus');
            $t->dropSoftDeletes();
        });
    }
};