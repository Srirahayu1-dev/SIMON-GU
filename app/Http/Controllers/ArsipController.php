<?php

namespace App\Http\Controllers;

use App\Models\ArsipScan;
use App\Models\GambarUkur;
use App\Models\StatusGu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArsipController extends Controller
{
    public function index()
    {
        $daftar = GambarUkur::with(['status', 'arsip', 'desa'])
            ->whereHas('status', fn ($q) => $q->where('urutan', '>=', 5))
            ->orderBy('status_id')->orderBy('tanggal_status_terakhir')->get();

        return view('arsip.index', ['daftar' => $daftar]);
    }

    // Tandai GU sudah di-scan. Berkas PDF hasil scan wajib diunggah.
    public function scan(Request $request, GambarUkur $gu)
    {
        if ($gu->status->urutan !== 5) {
            return back()->withErrors(['gu' => 'GU ini tidak berada pada tahap "Selesai".']);
        }

        $request->validate($this->aturanBerkas(), $this->pesanBerkas());

        // Berkas disimpan di storage/app/private/scan (tidak dapat dibuka langsung lewat alamat web)
        $path = $request->file('berkas')->store('scan');

        $status = StatusGu::where('urutan', 6)->firstOrFail();
        $gu->pindahStatus($status->id, 'Hasil scan diterima');
        ArsipScan::updateOrCreate(['gu_id' => $gu->id], [
            'sudah_scan' => true,
            'tanggal_scan' => now()->toDateString(),
            'petugas_scan_id' => auth()->id(),
            'file_scan' => $path,
        ]);

        return back()->with('ok', 'GU ' . $gu->nomor_gu . ' ditandai sudah di-scan dan berkas PDF tersimpan.');
    }

    // Unggah atau ganti berkas scan pada GU yang sudah berstatus "Sudah di-scan" atau "Diarsipkan"
    public function unggah(Request $request, GambarUkur $gu)
    {
        if ($gu->status->urutan < 6) {
            return back()->withErrors(['gu' => 'Berkas scan diunggah saat GU ditandai sudah di-scan.']);
        }

        $request->validate($this->aturanBerkas(), $this->pesanBerkas());

        $lama = optional($gu->arsip)->file_scan;
        $path = $request->file('berkas')->store('scan');

        ArsipScan::updateOrCreate(['gu_id' => $gu->id], ['file_scan' => $path]);

        if ($lama && Storage::exists($lama)) {
            Storage::delete($lama); // berkas lama diganti
        }

        return back()->with('ok', 'Berkas scan GU ' . $gu->nomor_gu . ' berhasil disimpan.');
    }

    // Menampilkan berkas PDF (hanya untuk pengguna yang sudah login)
    public function berkas(GambarUkur $gu)
    {
        $path = optional($gu->arsip)->file_scan;

        abort_unless($path && Storage::exists($path), 404, 'Berkas scan belum tersedia.');

        $nama = 'scan-GU-' . str_replace(['/', '\\'], '-', $gu->nomor_gu) . '.pdf';

        return Storage::response($path, $nama, ['Content-Type' => 'application/pdf']);
    }

    public function simpan(Request $request, GambarUkur $gu)
    {
        $request->validate(['lokasi_arsip' => 'required|string|max:100']);

        if ($gu->status->urutan !== 6) {
            return back()->withErrors(['gu' => 'GU ini belum berstatus "Sudah di-scan".']);
        }

        $status = StatusGu::where('urutan', 7)->firstOrFail();
        $gu->pindahStatus($status->id, 'Lokasi: ' . $request->lokasi_arsip);
        ArsipScan::updateOrCreate(['gu_id' => $gu->id], ['lokasi_arsip' => $request->lokasi_arsip]);

        return back()->with('ok', 'GU ' . $gu->nomor_gu . ' diarsipkan di ' . $request->lokasi_arsip . '.');
    }

    private function aturanBerkas(): array
    {
        return ['berkas' => 'required|file|mimes:pdf|max:10240']; // PDF, maksimal 10 MB
    }

    private function pesanBerkas(): array
    {
        return [
            'berkas.required' => 'Pilih berkas PDF hasil scan.',
            'berkas.file' => 'Berkas yang dipilih tidak valid.',
            'berkas.uploaded' => 'Berkas gagal diunggah. Ukurannya mungkin melebihi batas server.',
            'berkas.mimes' => 'Berkas harus berformat PDF.',
            'berkas.max' => 'Ukuran berkas maksimal 10 MB.',
        ];
    }
}