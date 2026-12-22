<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusGu extends Model
{
    protected $table = 'status_gu';
    public $timestamps = false;
    protected $guarded = [];

    // Warna badge Bootstrap per tahap
    public function getWarnaAttribute(): string
    {
        return [1 => 'secondary', 2 => 'warning', 3 => 'warning', 4 => 'warning',
                5 => 'info', 6 => 'success', 7 => 'success'][$this->urutan] ?? 'secondary';
    }
}