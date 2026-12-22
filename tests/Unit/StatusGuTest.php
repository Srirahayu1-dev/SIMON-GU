<?php

namespace Tests\Unit;

use App\Models\StatusGu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatusGuTest extends TestCase
{
    use RefreshDatabase;

    public function test_status_urutan_satu_memiliki_warna_secondary(): void
    {
        $status = StatusGu::create([
            'nama_status' => 'Tahap Awal',
            'urutan' => 1,
        ]);

        $this->assertEquals('secondary', $status->warna);
    }

    public function test_status_urutan_dua_sampai_empat_memiliki_warna_warning(): void
    {
        foreach ([2, 3, 4] as $urutan) {
            $status = StatusGu::create([
                'nama_status' => 'Tahap ' . $urutan,
                'urutan' => $urutan,
            ]);

            $this->assertEquals('warning', $status->warna);
        }
    }

    public function test_status_urutan_lima_memiliki_warna_info(): void
    {
        $status = StatusGu::create([
            'nama_status' => 'Tahap Arsip',
            'urutan' => 5,
        ]);

        $this->assertEquals('info', $status->warna);
    }

    public function test_status_urutan_enam_dan_tujuh_memiliki_warna_success(): void
    {
        foreach ([6, 7] as $urutan) {
            $status = StatusGu::create([
                'nama_status' => 'Tahap Scan ' . $urutan,
                'urutan' => $urutan,
            ]);

            $this->assertEquals('success', $status->warna);
        }
    }

    public function test_status_dengan_urutan_tidak_dikenal_memiliki_warna_default(): void
    {
        $status = new StatusGu([
            'nama_status' => 'Tahap Tidak Dikenal',
            'urutan' => 8,
        ]);

        $this->assertEquals('secondary', $status->warna);
    }
}
