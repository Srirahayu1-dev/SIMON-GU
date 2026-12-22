<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class GambarUkur extends Model
{
    use SoftDeletes;

    protected $table = 'gambar_ukur';
    protected $guarded = [];
    protected $casts = [
        'tanggal_ukur' => 'date',
        'tanggal_status_terakhir' => 'date',
        'deleted_at' => 'datetime',
    ];

    public function desa()        { return $this->belongsTo(Desa::class, 'desa_id'); }
    public function status()      { return $this->belongsTo(StatusGu::class, 'status_id'); }
    public function petugasUkur() { return $this->belongsTo(User::class, 'petugas_ukur_id'); }
    public function penghapus()   { return $this->belongsTo(User::class, 'dihapus_oleh'); }
    public function arsip()       { return $this->hasOne(ArsipScan::class, 'gu_id'); }
    public function riwayat()     { return $this->hasMany(RiwayatStatus::class, 'gu_id')->orderByDesc('waktu_perubahan')->orderByDesc('id'); }

    // Lama berada di tahap saat ini (hari)
    public function getLamaHariAttribute(): int
    {
        return (int) $this->tanggal_status_terakhir->diffInDays(now());
    }

    // GU belum di-scan (urutan <= 5) dan terlalu lama di satu tahap
    public function scopeTertunda($query, int $hari = 14)
    {
        return $query->whereHas('status', fn ($q) => $q->where('urutan', '<=', 5))
                     ->where('tanggal_status_terakhir', '<=', now()->subDays($hari)->toDateString());
    }

    // Pindah status + catat riwayat dalam satu transaksi
    public function pindahStatus(int $statusBaruId, ?string $catatan = null): void
    {
        DB::transaction(function () use ($statusBaruId, $catatan) {
            $lama = $this->status_id;
            $this->update([
                'status_id' => $statusBaruId,
                'tanggal_status_terakhir' => now()->toDateString(),
            ]);
            RiwayatStatus::create([
                'gu_id' => $this->id,
                'status_lama_id' => $lama,
                'status_baru_id' => $statusBaruId,
                'user_id' => auth()->id(),
                'catatan' => $catatan,
                'waktu_perubahan' => now(),
            ]);
        });
    }
}