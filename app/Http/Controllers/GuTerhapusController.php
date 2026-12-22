<?php

namespace App\Http\Controllers;

use App\Models\GambarUkur;

// Daftar GU yang sudah dihapus dan pemulihannya (khusus admin)
class GuTerhapusController extends Controller
{
    public function index()
    {
        $daftar = GambarUkur::onlyTrashed()
            ->with(['desa.kecamatan', 'status', 'penghapus'])
            ->orderByDesc('deleted_at')
            ->paginate(10);

        return view('gu-terhapus.index', compact('daftar'));
    }

    public function pulihkan(int $id)
    {
        $gu = GambarUkur::onlyTrashed()->findOrFail($id);

        $gu->forceFill(['dihapus_oleh' => null, 'alasan_hapus' => null]);
        $gu->restore();

        return back()->with('ok', 'GU ' . $gu->nomor_gu . ' berhasil dipulihkan dan tampil kembali di Data GU.');
    }
}