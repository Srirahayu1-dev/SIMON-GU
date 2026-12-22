<?php

namespace App\Http\Controllers;

use App\Models\StatusGu;
use App\Support\XlsxWriter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Rekap jumlah GU per kecamatan dan per bulan (berdasarkan tanggal ukur)
class RekapController extends Controller
{
    public function index(Request $request)
    {
        return view('laporan.rekap', $this->data($request));
    }

    public function excel(Request $request)
    {
        $d = $this->data($request);
        $statuses = $d['statuses'];

        // Lembar 1: rekap per kecamatan
        $kec = [['Rekap GU per kecamatan'], ['Periode: ' . $d['periodeTeks']], []];
        $kec[] = array_merge(['Kecamatan'], $statuses->pluck('nama_status')->all(), ['Total']);
        $indeksHeader = count($kec) - 1;
        foreach ($d['barisKec'] as $b) {
            $kec[] = array_merge([$b['nama']], array_values($b['per']), [$b['total']]);
        }
        $kec[] = array_merge(['Jumlah'], array_values($d['totalStatus']), [$d['totalKec']]);

        // Lembar 2: rekap per bulan
        $bln = [['Rekap GU per bulan (tanggal ukur)'], ['Periode: ' . $d['periodeTeks']], []];
        $bln[] = ['Bulan', 'Jumlah GU', 'Sudah selesai', 'Belum selesai'];
        foreach ($d['perBulan'] as $b) {
            $bln[] = [$b['label'], $b['total'], $b['selesai'], $b['belum']];
        }
        $bln[] = ['Jumlah', $d['totalBulan']['total'], $d['totalBulan']['selesai'], $d['totalBulan']['belum']];

        $berkas = XlsxWriter::buatBerkas([
            ['nama' => 'Rekap per kecamatan', 'baris' => $kec, 'tebal' => [0, $indeksHeader, count($kec) - 1]],
            ['nama' => 'Rekap per bulan', 'baris' => $bln, 'tebal' => [0, 3, count($bln) - 1]],
        ]);

        return response()->download($berkas, 'rekap-gu-' . now()->format('Ymd') . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    private function data(Request $request): array
    {
        $request->validate([
            'dari' => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari',
        ], [
            'sampai.after_or_equal' => 'Tanggal sampai tidak boleh lebih awal dari tanggal dari.',
        ]);

        $statuses = StatusGu::orderBy('urutan')->get();
        $dari = $request->dari;
        $sampai = $request->sampai;

        // GU yang sudah dihapus tidak ikut dihitung (query langsung ke tabel perlu disaring manual)
        $dasar = fn () => DB::table('gambar_ukur as g')
            ->join('desa as d', 'd.id', '=', 'g.desa_id')
            ->join('kecamatan as k', 'k.id', '=', 'd.kecamatan_id')
            ->join('status_gu as s', 's.id', '=', 'g.status_id')
            ->whereNull('g.deleted_at')
            ->when($dari, fn ($q, $v) => $q->whereDate('g.tanggal_ukur', '>=', $v))
            ->when($sampai, fn ($q, $v) => $q->whereDate('g.tanggal_ukur', '<=', $v));

        // Per kecamatan: jumlah GU pada tiap status
        $hitung = [];
        $baris = $dasar()
            ->select('k.nama_kecamatan as kec', 's.urutan', DB::raw('count(*) as total'))
            ->groupBy('k.nama_kecamatan', 's.urutan')
            ->get();
        foreach ($baris as $r) {
            $hitung[$r->kec][$r->urutan] = (int) $r->total;
        }

        $barisKec = [];
        $totalStatus = array_fill_keys($statuses->pluck('urutan')->all(), 0);
        foreach ($hitung as $nama => $perUrutan) {
            $per = [];
            foreach ($statuses as $s) {
                $per[$s->urutan] = $perUrutan[$s->urutan] ?? 0;
                $totalStatus[$s->urutan] += $per[$s->urutan];
            }
            $barisKec[] = ['nama' => $nama, 'per' => $per, 'total' => array_sum($per)];
        }
        usort($barisKec, fn ($a, $b) => [$b['total'], $a['nama']] <=> [$a['total'], $b['nama']]);

        // Per bulan (berdasarkan tanggal ukur)
        $perBulan = [];
        $totalBulan = ['total' => 0, 'selesai' => 0, 'belum' => 0];
        $bulan = $dasar()
            ->select(
                DB::raw("DATE_FORMAT(g.tanggal_ukur, '%Y-%m') as bulan"),
                DB::raw('count(*) as total'),
                DB::raw('sum(case when s.urutan >= 5 then 1 else 0 end) as selesai')
            )
            ->groupBy('bulan')->orderBy('bulan')->get();
        foreach ($bulan as $r) {
            $total = (int) $r->total;
            $selesai = (int) $r->selesai;
            $perBulan[] = [
                'label' => Carbon::createFromFormat('Y-m-d', $r->bulan . '-01')->locale('id')->translatedFormat('F Y'),
                'total' => $total, 'selesai' => $selesai, 'belum' => $total - $selesai,
            ];
            $totalBulan['total'] += $total;
            $totalBulan['selesai'] += $selesai;
            $totalBulan['belum'] += $total - $selesai;
        }

        $periodeTeks = ($dari || $sampai)
            ? ($dari ? Carbon::parse($dari)->format('d-m-Y') : 'awal') . ' sampai ' . ($sampai ? Carbon::parse($sampai)->format('d-m-Y') : 'sekarang')
            : 'Semua tanggal ukur';

        return [
            'statuses' => $statuses,
            'barisKec' => $barisKec,
            'totalStatus' => $totalStatus,
            'totalKec' => array_sum($totalStatus),
            'perBulan' => $perBulan,
            'totalBulan' => $totalBulan,
            'periodeTeks' => $periodeTeks,
        ];
    }
}