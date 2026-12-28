@extends('layouts.app')
@section('judul', $p->nama_lengkap)
@section('isi')
<p><a href="{{ route('admin.index') }}">&laquo; Kembali</a></p>
<div class="kartu gulir">
    <h2>{{ $p->nama_lengkap }} <small>{{ $p->nomor ?? 'belum dikirim' }}</small></h2>
    <table>
        <tr><th>Email akun</th><td>{{ $p->user->email }}</td></tr>
        @foreach (\App\Models\Pendaftar::ISIAN as $kolom)
            <tr><th>{{ ucwords(str_replace('_', ' ', $kolom)) }}</th>
                <td>{{ $kolom === 'tanggal_lahir' ? $p->tanggal_lahir->format('d-m-Y') : ($p->$kolom ?: '-') }}</td></tr>
        @endforeach
    </table>
</div>
<div class="kartu">
    <h3>Berkas</h3>
    <ul>
        @foreach (config('pmb.berkas') as $jenis => [$label])
            @php($ada = $p->berkas->firstWhere('jenis', $jenis))
            <li>{{ $label }}: @if ($ada)<a href="{{ route('berkas.lihat', $ada) }}" target="_blank">Lihat</a>@else belum ada @endif</li>
        @endforeach
    </ul>
</div>
@if ($p->nomor)
    <form method="post" action="{{ route('admin.status', $p) }}" class="kartu">
        @csrf
        <label>Status<select name="status">
            @foreach (config('pmb.status') as $k => $l)
                @if ($k !== 'draf')<option value="{{ $k }}" @selected($p->status === $k)>{{ $l }}</option>@endif
            @endforeach
        </select></label>
        <label>Catatan untuk pendaftar (wajib jika perlu diperbaiki)<textarea name="catatan" rows="3">{{ $p->catatan }}</textarea></label>
        <button class="tombol">Simpan</button>
    </form>
@endif
@endsection
