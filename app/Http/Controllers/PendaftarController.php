<?php

namespace App\Http\Controllers;

use App\Models\Berkas;
use App\Models\Gelombang;
use App\Models\Pendaftar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PendaftarController extends Controller
{
    public function dashboard(Request $request)
    {
        if ($request->user()->is_admin) {
            return redirect()->route('admin.index');
        }

        return view('dashboard', [
            'p' => $request->user()->pendaftar()->with('berkas', 'gelombang')->first(),
            'aktif' => Gelombang::aktif(),
        ]);
    }

    public function formulir(Request $request)
    {
        $p = $request->user()->pendaftar()->first() ?? new Pendaftar;
        abort_unless($p->bisaDiubah(), 403, 'Formulir sudah dikirim dan tidak bisa diubah.');

        return view('formulir', ['p' => $p]);
    }

    public function simpan(Request $request)
    {
        $p = $request->user()->pendaftar()->first();
        abort_if($p && ! $p->bisaDiubah(), 403);

        $data = $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'nisn' => ['required', 'digits:10', Rule::unique('pendaftar', 'nisn')->ignore($p?->id)],
            'nik' => 'required|digits:16',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date|before:today',
            'alamat' => 'required|string|max:500',
            'asal_sekolah' => 'required|string|max:150',
            'nama_ayah' => 'required|string|max:100',
            'nama_ibu' => 'required|string|max:100',
            'pekerjaan_ortu' => 'nullable|string|max:100',
            'wa_ortu' => ['required', 'regex:/^[0-9+]{9,16}$/'],
            'keterampilan' => ['required', Rule::in(config('pmb.keterampilan'))],
            'beasiswa' => ['nullable', Rule::in(config('pmb.beasiswa'))],
        ]);

        $p ??= $request->user()->pendaftar()->make();
        $p->fill($data)->save();

        return redirect()->route('dashboard')->with('ok', 'Data tersimpan. Lanjutkan dengan mengunggah berkas.');
    }

    public function unggah(Request $request)
    {
        $p = $request->user()->pendaftar()->first();
        abort_unless($p, 403, 'Isi formulir terlebih dahulu.');

        $jenis = (string) $request->input('jenis');
        abort_unless(array_key_exists($jenis, config('pmb.berkas')), 422);

        // Ijazah/SKL/bukti bayar boleh menyusul setelah formulir dikirim
        $menyusul = in_array($jenis, ['ijazah', 'skl', 'bukti_bayar'], true);
        abort_unless($p->bisaDiubah() || $menyusul, 403);

        $tipe = str_starts_with($jenis, 'foto_') ? 'jpg,jpeg,png' : 'jpg,jpeg,png,pdf';
        $request->validate(['file' => "required|file|mimes:$tipe|max:2048"]);

        $lama = $p->berkas()->where('jenis', $jenis)->value('path');
        $path = $request->file('file')->store("berkas/{$p->id}", 'local');
        $p->berkas()->updateOrCreate(['jenis' => $jenis], ['path' => $path]);

        if ($lama) {
            Storage::disk('local')->delete($lama);
        }

        return back()->with('ok', 'Berkas berhasil diunggah.');
    }

    public function lihatBerkas(Request $request, Berkas $berkas)
    {
        $user = $request->user();
        abort_unless($user->is_admin || $berkas->pendaftar->user_id === $user->id, 403);

        return Storage::disk('local')->response($berkas->path);
    }

    public function kirim(Request $request)
    {
        $p = $request->user()->pendaftar()->first();
        abort_unless($p && $p->bisaDiubah(), 403);

        if ($kurang = $p->berkasKurang()) {
            return back()->withErrors(['kirim' => 'Berkas belum lengkap: '.implode(', ', $kurang)]);
        }

        // Kiriman perbaikan tetap memakai gelombang dan nomor yang lama
        if (! $p->gelombang_id) {
            $aktif = Gelombang::aktif();
            if (! $aktif) {
                return back()->withErrors(['kirim' => 'Belum ada gelombang pendaftaran yang dibuka hari ini. Data Anda tetap tersimpan.']);
            }
            $p->gelombang_id = $aktif->id;
            $p->nomor = sprintf('PMB27-%04d', $p->id);
        }

        $p->status = 'dikirim';
        $p->catatan = null;
        $p->dikirim_pada = now();
        $p->save();

        return redirect()->route('dashboard')->with('ok', 'Pendaftaran terkirim.');
    }

    public function bukti(Request $request)
    {
        $p = $request->user()->pendaftar()->first();
        abort_unless($p?->nomor, 404);

        return view('bukti', ['p' => $p]);
    }
}
