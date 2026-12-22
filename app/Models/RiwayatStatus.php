<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatStatus extends Model
{
    protected $table = 'riwayat_status';
    public $timestamps = false;
    protected $guarded = [];
    protected $casts = ['waktu_perubahan' => 'datetime'];

    public function statusLama() { return $this->belongsTo(StatusGu::class, 'status_lama_id'); }
    public function statusBaru() { return $this->belongsTo(StatusGu::class, 'status_baru_id'); }
    public function user()       { return $this->belongsTo(User::class, 'user_id'); }
}