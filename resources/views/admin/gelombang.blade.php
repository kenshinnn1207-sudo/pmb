@extends('layouts.app')
@section('judul', 'Gelombang')
@section('isi')
<p><a href="{{ route('admin.index') }}">&laquo; Kembali</a></p>
<h2>Gelombang dan Biaya</h2>
<p><small>Kosongkan biaya jika belum ditentukan. Isi 0 untuk gratis.</small></p>
@foreach ($gelombang as $g)
    <form method="post" action="{{ route('admin.gelombang.simpan', $g) }}" class="kartu dua">
        @csrf
        <h3>{{ $g->nama }}</h3><span></span>
        <label>Mulai<input type="date" name="mulai" value="{{ $g->mulai->format('Y-m-d') }}" required></label>
        <label>Selesai<input type="date" name="selesai" value="{{ $g->selesai->format('Y-m-d') }}" required></label>
        <label>Biaya pendaftaran (Rp)<input type="number" min="0" name="biaya_formulir" value="{{ $g->biaya_formulir }}"></label>
        <label>Biaya masuk (Rp)<input type="number" min="0" name="biaya_masuk" value="{{ $g->biaya_masuk }}"></label>
        <div><button class="tombol">Simpan</button></div>
    </form>
@endforeach
@endsection
