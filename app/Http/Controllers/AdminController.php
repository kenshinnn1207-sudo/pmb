<?php

namespace App\Http\Controllers;

use App\Models\Gelombang;
use App\Models\Pendaftar;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    private function saring(Request $request)
    {
        return Pendaftar::with('gelombang')
            ->when($request->query('gelombang'), fn ($q, $v) => $q->where('gelombang_id', $v))
            ->when($request->query('status'), fn ($q, $v) => $q->where('status', $v))
            ->when($request->query('cari'), fn ($q, $v) => $q->where(fn ($w) => $w
                ->where('nama_lengkap', 'like', "%$v%")
                ->orWhere('nisn', 'like', "%$v%")
                ->orWhere('nomor', 'like', "%$v%")))
            ->latest('id');
    }

    public function index(Request $request)
    {
        return view('admin.index', [
            'daftar' => $this->saring($request)->paginate(25)->withQueryString(),
            'gelombang' => Gelombang::orderBy('mulai')->get(),
            'rekap' => Pendaftar::selectRaw('status, count(*) as jumlah')->groupBy('status')->pluck('jumlah', 'status'),
        ]);
    }

    public function show(Pendaftar $pendaftar)
    {
        return view('admin.show', ['p' => $pendaftar->load('berkas', 'gelombang', 'user')]);
    }

    public function status(Request $request, Pendaftar $pendaftar)
    {
        abort_unless($pendaftar->nomor, 422, 'Pendaftaran belum dikirim.');

        $data = $request->validate([
            'status' => ['required', Rule::in(array_diff(array_keys(config('pmb.status')), ['draf']))],
            'catatan' => 'nullable|string|max:1000|required_if:status,perbaikan',
        ]);
        $pendaftar->status = $data['status'];
        $pendaftar->catatan = $data['catatan'] ?? null;
        $pendaftar->save();

        return back()->with('ok', 'Status diperbarui.');
    }

    public function ekspor(Request $request)
    {
        $query = $this->saring($request);

        return response()->streamDownload(function () use ($query) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF"); // agar Excel membaca UTF-8
            $tulis = fn (array $baris) => fputcsv($f, $baris, ';', '"', '');
            $tulis(array_merge(['nomor', 'gelombang', 'status'], Pendaftar::ISIAN));

            foreach ($query->get() as $p) {
                $baris = [$p->nomor, $p->gelombang?->nama, $p->status];
                foreach (Pendaftar::ISIAN as $kolom) {
                    $nilai = $kolom === 'tanggal_lahir' ? $p->tanggal_lahir->format('d-m-Y') : (string) $p->$kolom;
                    // NIK, NISN, dan nomor WA ditulis sebagai teks agar angka tidak berubah di Excel
                    if (in_array($kolom, ['nik', 'nisn', 'wa_ortu'], true)) {
                        $nilai = '="'.$nilai.'"';
                    } elseif (preg_match('/^[=+\-@\t\r]/', $nilai)) {
                        $nilai = "'".$nilai; // cegah formula injection
                    }
                    $baris[] = $nilai;
                }
                $tulis($baris);
            }
            fclose($f);
        }, 'pendaftar-pmb.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function gelombang()
    {
        return view('admin.gelombang', ['gelombang' => Gelombang::orderBy('mulai')->get()]);
    }

    public function simpanGelombang(Request $request, Gelombang $gelombang)
    {
        $gelombang->update($request->validate([
            'mulai' => 'required|date',
            'selesai' => 'required|date|after_or_equal:mulai',
            'biaya_formulir' => 'nullable|integer|min:0|max:100000000',
            'biaya_masuk' => 'nullable|integer|min:0|max:100000000',
        ]));

        return back()->with('ok', $gelombang->nama.' disimpan.');
    }
}
