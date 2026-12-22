<?php

namespace App\Http\Controllers;

use App\Models\GambarUkur;
use App\Models\StatusGu;
use Illuminate\Http\Request;
use App\Support\XlsxWriter;

class LaporanController extends Controller
{
    // Halaman laporan. Pratinjau baru tampil setelah tombol "Tampilkan pratinjau" diklik.
    public function index(Request $request)
    {
        $daftarStatus = StatusGu::orderBy('urutan')->get();
        $baris = null;

        if ($request->has('pratinjau')) {
            // Aturan sama dengan ekspor, sehingga pratinjau = isi file yang akan diunduh
            $baris = $this->saring($request, true)->paginate(10)->withQueryString();
        }

        return view('laporan.index', compact('baris', 'daftarStatus'));
    }

    // Mengunduh CSV. Periode (tanggal mulai dan akhir) dan minimal satu status wajib dipilih.
    public function export(Request $request)
    {
        $query = $this->saring($request, true);

        // Format berkas dipilih di pop-up konfirmasi: CSV (bawaan) atau Excel
        if ($request->input('format') === 'xlsx') {
            return $this->unduhExcel($query, 'laporan-gu-' . now()->format('Ymd') . '.xlsx');
        }

        $nama = 'laporan-gu-' . now()->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
            fputcsv($f, ['No. GU', 'No. Berkas', 'Pemohon', 'Kecamatan', 'Desa', 'Tanggal Ukur',
                         'Status', 'Lama di Tahap (hari)', 'Lokasi Arsip'], ';');

            $query->chunk(200, function ($rows) use ($f) {
                foreach ($rows as $g) {
                    fputcsv($f, [
                        $g->nomor_gu, $g->nomor_berkas, $g->nama_pemohon,
                        $g->desa->kecamatan->nama_kecamatan, $g->desa->nama_desa,
                        $g->tanggal_ukur->format('d-m-Y'), $g->status->nama_status,
                        $g->lama_hari, $g->arsip?->lokasi_arsip,
                    ], ';');
                }
            });
            fclose($f);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // Mengunduh laporan sebagai berkas Excel (.xlsx) dengan isi yang sama seperti CSV
    private function unduhExcel($query, string $nama)
    {
        $baris = [['No. GU', 'No. Berkas', 'Pemohon', 'Kecamatan', 'Desa', 'Tanggal Ukur',
                   'Status', 'Lama di Tahap (hari)', 'Lokasi Arsip']];

        $query->chunk(200, function ($rows) use (&$baris) {
            foreach ($rows as $g) {
                $baris[] = [
                    $g->nomor_gu, $g->nomor_berkas, $g->nama_pemohon,
                    $g->desa->kecamatan->nama_kecamatan, $g->desa->nama_desa,
                    $g->tanggal_ukur->format('d-m-Y'), $g->status->nama_status,
                    (int) $g->lama_hari, $g->arsip?->lokasi_arsip,
                ];
            }
        });

        $berkas = XlsxWriter::buatBerkas([['nama' => 'Laporan GU', 'baris' => $baris, 'tebal' => [0]]]);

        return response()->download($berkas, $nama, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    // Menyusun query berdasarkan periode tanggal ukur dan status GU.
    // Kalau $wajib = true, semua pilihan harus terisi.
    private function saring(Request $request, bool $wajib = false)
    {
        $aturan = [
            'dari'     => 'nullable|date',
            'sampai'   => 'nullable|date|after_or_equal:dari',
            'status'   => 'nullable|array',
            'status.*' => 'integer|exists:status_gu,id',
        ];

        if ($wajib) {
            $aturan['dari']   = 'required|date';
            $aturan['sampai'] = 'required|date|after_or_equal:dari';
            $aturan['status'] = 'required|array|min:1';
        }

        $request->validate($aturan, [
            'dari.required'         => 'Tanggal mulai wajib diisi.',
            'sampai.required'       => 'Tanggal akhir wajib diisi.',
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal mulai.',
            'status.required'       => 'Pilih minimal satu status GU.',
            'status.min'            => 'Pilih minimal satu status GU.',
        ]);

        return GambarUkur::with(['desa.kecamatan', 'status', 'arsip'])
            ->when($request->filled('dari'), fn ($q) => $q->whereDate('tanggal_ukur', '>=', $request->dari))
            ->when($request->filled('sampai'), fn ($q) => $q->whereDate('tanggal_ukur', '<=', $request->sampai))
            ->when($request->filled('status'), fn ($q) => $q->whereIn('status_id', $request->status))
            ->orderBy('id');
    }
}