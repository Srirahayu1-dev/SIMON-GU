<?php

namespace App\Http\Controllers;

use App\Models\GambarUkur;
use App\Models\StatusGu;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $statuses = StatusGu::orderBy('urutan')->get();
        $hitung = GambarUkur::select('status_id', DB::raw('count(*) as total'))
            ->groupBy('status_id')->pluck('total', 'status_id');

        // jumlah GU per urutan status (1..7)
        $perUrutan = $statuses->mapWithKeys(fn ($s) => [$s->urutan => (int) ($hitung[$s->id] ?? 0)]);

        
        $total    = $perUrutan->sum();
        $diproses = $perUrutan->get(2, 0)
                    + $perUrutan->get(3, 0)
                    + $perUrutan->get(4, 0);
        $selesai  = $perUrutan->get(5, 0);
        $discan   = $perUrutan->get(6, 0)
                    + $perUrutan->get(7, 0);


        // Query langsung ke tabel tidak otomatis menyaring GU terhapus, jadi disaring manual
        $perKecamatan = DB::table('gambar_ukur')
            ->whereNull('gambar_ukur.deleted_at')
            ->join('desa', 'desa.id', '=', 'gambar_ukur.desa_id')
            ->join('kecamatan', 'kecamatan.id', '=', 'desa.kecamatan_id')
            ->select('kecamatan.nama_kecamatan', DB::raw('count(*) as total'))
            ->groupBy('kecamatan.nama_kecamatan')
            ->orderByDesc('total')->limit(8)->get();

        $tertunda = GambarUkur::with(['status', 'desa.kecamatan'])
            ->tertunda(14)->orderBy('tanggal_status_terakhir')->get();

        return view('dashboard', [
            'total' => $total, 'diproses' => $diproses, 'selesai' => $selesai, 'discan' => $discan,
            'tertunda' => $tertunda,
            'labelStatus' => $statuses->pluck('nama_status'),
            'dataStatus' => $perUrutan->values(),
            'labelKec' => $perKecamatan->pluck('nama_kecamatan'),
            'dataKec' => $perKecamatan->pluck('total'),
        ]);
    }
}