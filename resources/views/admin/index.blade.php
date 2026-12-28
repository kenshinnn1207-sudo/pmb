@extends('layouts.app')
@section('judul', 'Panel Panitia')
@section('isi')
<h2>Panel Panitia</h2>
<p><a href="{{ route('admin.gelombang') }}">Atur gelombang dan biaya</a></p>
<div class="kisi kecil">
    @foreach (config('pmb.status') as $kunci => $label)
        <div class="kartu">{{ $label }}<br><b>{{ $rekap[$kunci] ?? 0 }}</b></div>
    @endforeach
</div>
<form class="kartu dua">
    <label>Cari nama/NISN/nomor<input name="cari" value="{{ request('cari') }}"></label>
    <label>Gelombang<select name="gelombang"><option value="">Semua</option>
        @foreach ($gelombang as $g)<option value="{{ $g->id }}" @selected(request('gelombang') == $g->id)>{{ $g->nama }}</option>@endforeach
    </select></label>
    <label>Status<select name="status"><option value="">Semua</option>
        @foreach (config('pmb.status') as $k => $l)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $l }}</option>@endforeach
    </select></label>
    <div><button class="tombol">Tampilkan</button> <a class="tombol emas" href="{{ route('admin.ekspor', request()->query()) }}">Ekspor Excel (CSV)</a></div>
</form>
<div class="kartu gulir">
    <table>
        <tr><th>Nomor</th><th>Nama</th><th>Asal sekolah</th><th>Gelombang</th><th>Status</th></tr>
        @forelse ($daftar as $p)
            <tr>
                <td>{{ $p->nomor ?? '-' }}</td>
                <td><a href="{{ route('admin.show', $p) }}">{{ $p->nama_lengkap }}</a></td>
                <td>{{ $p->asal_sekolah }}</td>
                <td>{{ $p->gelombang?->nama ?? '-' }}</td>
                <td>{{ config('pmb.status')[$p->status] }}</td>
            </tr>
        @empty
            <tr><td colspan="5">Belum ada pendaftar.</td></tr>
        @endforelse
    </table>
</div>
@if ($daftar->hasPages())
    <p>@if ($daftar->previousPageUrl())<a href="{{ $daftar->previousPageUrl() }}">&laquo; Sebelumnya</a>@endif
       Halaman {{ $daftar->currentPage() }} dari {{ $daftar->lastPage() }}
       @if ($daftar->nextPageUrl())<a href="{{ $daftar->nextPageUrl() }}">Berikutnya &raquo;</a>@endif</p>
@endif
@endsection
