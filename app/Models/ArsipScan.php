<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArsipScan extends Model
{
    protected $table = 'arsip_scan';
    protected $guarded = [];
    protected $casts = ['sudah_scan' => 'boolean', 'tanggal_scan' => 'date'];
}