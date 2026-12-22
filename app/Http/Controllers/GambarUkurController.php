<?php

namespace App\Http\Controllers;

use App\Models\Desa;
use App\Models\GambarUkur;
use App\Models\Kecamatan;
use App\Models\RiwayatStatus;
use App\Models\StatusGu;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class GambarUkurController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'dari' => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari',
            'kecamatan' => 'nullable|integer',
            'petugas' => 'nullable|integer',
        ], [
            'sampai.after_or_equal' => 'Tanggal sampai tidak boleh lebih awal dari tanggal dari.',
        ]);

        $daftar = GambarUkur::with(['desa.kecamatan', 'status'])
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w
                ->where('nomor_gu', 'like', "%$v%")
                ->orWhere('nama_pemohon', 'like', "%$v%")
                ->orWhere('nomor_berkas', 'like', "%$v%")))
            ->when($request->status, fn ($q, $v) => $q->where('status_id', $v))
            ->when($request->kecamatan, fn ($q, $v) => $q->whereHas('desa', fn ($d) => $d->where('kecamatan_id', $v)))
            ->when($request->petugas, fn ($q, $v) => $q->where('petugas_ukur_id', $v))
            ->when($request->dari, fn ($q, $v) => $q->whereDate('tanggal_ukur', '>=', $v))
            ->when($request->sampai, fn ($q, $v) => $q->whereDate('tanggal_ukur', '<=', $v))
            ->latest('id')->paginate(10)->withQueryString();

        // Daftar desa dipakai oleh pop-up "Tambah GU" (hanya admin dan petugas ukur)
        $bisaTambah = in_array(auth()->user()->role, ['admin', 'ukur']);

        return view('gu.index', [
            'daftar' => $daftar,
            'statuses' => StatusGu::orderBy('urutan')->get(),
            'kecamatanList' => Kecamatan::orderBy('nama_kecamatan')->get(),
            'petugasList' => User::whereIn('role', ['admin', 'ukur'])->orderBy('name')->get(['id', 'name']),
            'desa' => $bisaTambah ? Desa::with('kecamatan')->orderBy('nama_desa')->get() : collect(),
        ]);
    }

    // Form tambah GU sekarang berupa pop-up di halaman daftar
    public function create()
    {
        return redirect()->route('gu.index')->with('tambah', true);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_gu' => ['required', 'string', 'max:50', 'regex:/^\d{1,5}\/\d{4}$/', 'unique:gambar_ukur,nomor_gu'],
            'nomor_berkas' => 'required|string|max:50',
            'nama_pemohon' => 'required|string|max:150',
            'desa_id' => 'required|exists:desa,id',
            'tanggal_ukur' => 'required|date|after_or_equal:2000-01-01|before_or_equal:today',
            'keterangan' => 'nullable|string|max:500',
        ], [
            'desa_id.required' => 'Pilih desa dari daftar hasil pencarian.',
            'desa_id.exists' => 'Desa tidak valid. Pilih dari daftar hasil pencarian.',
            'nomor_gu.unique' => 'Nomor GU sudah dipakai, termasuk oleh GU yang sudah dihapus. Gunakan nomor lain atau minta admin memulihkan GU lama.',
            'nomor_gu.regex' => 'Format Nomor GU harus nomor/tahun, contoh 131/2026.',
            'tanggal_ukur.before_or_equal' => 'Tanggal ukur tidak boleh melebihi hari ini.',
            'tanggal_ukur.after_or_equal' => 'Tanggal ukur tidak boleh sebelum 1 Januari 2000.',
        ]);

        $awal = StatusGu::where('urutan', 1)->firstOrFail();

        $gu = DB::transaction(function () use ($data, $awal) {
            $gu = GambarUkur::create($data + [
                'petugas_ukur_id' => auth()->id(),
                'status_id' => $awal->id,
                'tanggal_status_terakhir' => now()->toDateString(),
            ]);
            RiwayatStatus::create([
                'gu_id' => $gu->id, 'status_lama_id' => null, 'status_baru_id' => $awal->id,
                'user_id' => auth()->id(), 'catatan' => 'GU didaftarkan', 'waktu_perubahan' => now(),
            ]);
            return $gu;
        });

        return redirect()->route('gu.index')->with('ok', 'GU ' . $gu->nomor_gu . ' berhasil ditambahkan.');
    }

    // Detail GU: isi pop-up (dimuat lewat AJAX). Kalau dibuka langsung lewat alamat,
    // kembali ke daftar dan pop-up detail dibuka otomatis.
    public function show(Request $request, GambarUkur $gu)
    {
        if (! $request->ajax()) {
            return redirect()->route('gu.index')->with('buka', $gu->id);
        }

        $gu->load(['desa.kecamatan', 'status', 'petugasUkur', 'arsip', 'riwayat.statusLama', 'riwayat.statusBaru', 'riwayat.user']);

        // Pilihan status berikutnya sesuai peran
        $bisaUbah = in_array(auth()->user()->role, ['admin', 'ukur']);
        $maks = auth()->user()->role === 'admin' ? 7 : 5; // petugas ukur sampai "Selesai"
        $pilihan = $bisaUbah
            ? StatusGu::where('urutan', '>', $gu->status->urutan)->where('urutan', '<=', $maks)->orderBy('urutan')->get()
            : collect();

        // Daftar desa untuk kolom pencarian pada formulir "Ubah data" (admin dan petugas ukur)
        $desaPilihan = $bisaUbah
            ? Desa::with('kecamatan')->orderBy('nama_desa')->get()
                ->map(fn ($d) => ['id' => $d->id, 'desa' => $d->nama_desa, 'kec' => $d->kecamatan->nama_kecamatan])
                ->values()
            : collect();

        return view('gu._detail', [
            'gu' => $gu,
            'semuaStatus' => StatusGu::orderBy('urutan')->get(),
            'pilihan' => $pilihan,
            'desaPilihan' => $desaPilihan,
            // Pilihan status yang lebih awal, untuk koreksi "Mundurkan status" (khusus admin)
            'mundurPilihan' => auth()->user()->role === 'admin'
                ? StatusGu::where('urutan', '<', $gu->status->urutan)->orderBy('urutan')->get()
                : collect(),
        ]);
    }

    // Ubah data GU (admin dan petugas ukur). Aturannya sama dengan Tambah GU,
    // kecuali nomor GU boleh tetap sama dengan nomor GU milik GU ini sendiri.
    public function update(Request $request, GambarUkur $gu)
    {
        $validator = Validator::make($request->all(), [
            'nomor_gu' => ['required', 'string', 'max:50', 'regex:/^\d{1,5}\/\d{4}$/', Rule::unique('gambar_ukur', 'nomor_gu')->ignore($gu->id)],
            'nomor_berkas' => 'required|string|max:50',
            'nama_pemohon' => 'required|string|max:150',
            'desa_id' => 'required|exists:desa,id',
            'tanggal_ukur' => 'required|date|after_or_equal:2000-01-01|before_or_equal:today',
            'keterangan' => 'nullable|string|max:500',
        ], [
            'desa_id.required' => 'Pilih desa dari daftar hasil pencarian.',
            'desa_id.exists' => 'Desa tidak valid. Pilih dari daftar hasil pencarian.',
            'nomor_gu.unique' => 'Nomor GU sudah dipakai, termasuk oleh GU yang sudah dihapus. Gunakan nomor lain atau minta admin memulihkan GU lama.',
            'nomor_gu.regex' => 'Format Nomor GU harus nomor/tahun, contoh 131/2026.',
            'tanggal_ukur.before_or_equal' => 'Tanggal ukur tidak boleh melebihi hari ini.',
            'tanggal_ukur.after_or_equal' => 'Tanggal ukur tidak boleh sebelum 1 Januari 2000.',
        ]);

        if ($validator->fails()) {
            // Kesalahan disimpan di wadah "ubah" supaya tidak tercampur dengan pop-up Tambah GU
            return back()->withErrors($validator, 'ubah')->withInput()->with('buka', $gu->id);
        }

        $gu->update($validator->validated());

        return back()->with('ok', 'Data GU No. ' . $gu->nomor_gu . ' berhasil diubah.')->with('buka', $gu->id);
    }

    // Mundurkan status GU (koreksi, khusus admin). Alasan wajib dan ikut tercatat pada riwayat.
    public function mundurkan(Request $request, GambarUkur $gu)
    {
        $validator = Validator::make($request->all(), [
            'status_id' => 'required|exists:status_gu,id',
            'alasan' => 'required|string|min:5|max:200',
        ], [
            'status_id.required' => 'Pilih status tujuan.',
            'status_id.exists' => 'Status tujuan tidak valid.',
            'alasan.required' => 'Alasan koreksi wajib diisi.',
            'alasan.min' => 'Alasan koreksi minimal 5 karakter.',
            'alasan.max' => 'Alasan koreksi maksimal 200 karakter.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->with('buka', $gu->id);
        }

        $tujuan = StatusGu::findOrFail($request->status_id);

        if ($tujuan->urutan >= $gu->status->urutan) {
            return back()->withErrors(['status_id' => 'Status tujuan harus lebih awal dari status saat ini.'])->with('buka', $gu->id);
        }

        $berkasDihapus = null;

        DB::transaction(function () use ($gu, $tujuan, $request, &$berkasDihapus) {
            $gu->pindahStatus($tujuan->id, 'Dikoreksi mundur: ' . $request->alasan);

            // Kembali sebelum "Sudah di-scan": proses scan diulang, jadi data scan dan arsip dihapus.
            // Kembali ke "Sudah di-scan" dari "Diarsipkan": hanya lokasi arsip yang dikosongkan.
            $arsip = $gu->arsip;
            if ($arsip) {
                if ($tujuan->urutan < 6) {
                    $berkasDihapus = $arsip->file_scan;
                    $arsip->delete();
                } elseif ($tujuan->urutan === 6) {
                    $arsip->update(['lokasi_arsip' => null]);
                }
            }
        });

        if ($berkasDihapus && Storage::exists($berkasDihapus)) {
            Storage::delete($berkasDihapus);
        }

        return back()
            ->with('ok', 'Status GU ' . $gu->nomor_gu . ' dimundurkan ke "' . $tujuan->nama_status . '".')
            ->with('buka', $gu->id);
    }

    public function ubahStatus(Request $request, GambarUkur $gu)
    {
        $request->validate([
            'status_id' => 'required|exists:status_gu,id',
            'catatan' => 'nullable|string|max:255',
        ]);

        $baru = StatusGu::findOrFail($request->status_id);
        $maks = auth()->user()->role === 'admin' ? 7 : 5;

        if ($baru->urutan <= $gu->status->urutan || $baru->urutan > $maks) {
            return back()->withErrors(['status_id' => 'Perubahan status tidak diizinkan.'])->with('buka', $gu->id);
        }

        $gu->pindahStatus($baru->id, $request->catatan);

        // 'buka' membuat pop-up detail terbuka lagi setelah halaman dimuat ulang
        return back()->with('ok', 'Status diperbarui menjadi "' . $baru->nama_status . '".')->with('buka', $gu->id);
    }

    // Hapus GU (admin, petugas ukur, petugas arsip). Data tidak dihapus dari database,
    // hanya disembunyikan, dan dicatat siapa penghapusnya beserta alasannya.
    public function destroy(Request $request, GambarUkur $gu)
    {
        $validator = Validator::make($request->all(), [
            'alasan' => 'required|string|min:5|max:255',
        ], [
            'alasan.required' => 'Alasan penghapusan wajib diisi.',
            'alasan.min' => 'Alasan penghapusan minimal 5 karakter.',
            'alasan.max' => 'Alasan penghapusan maksimal 255 karakter.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->with('buka', $gu->id);
        }

        $nomor = $gu->nomor_gu;

        $gu->forceFill([
            'dihapus_oleh' => auth()->id(),
            'alasan_hapus' => $request->alasan,
        ])->save();
        $gu->delete();

        return back()->with('ok', 'GU ' . $nomor . ' berhasil dihapus. Admin dapat memulihkannya dari menu GU Terhapus.');
    }
}