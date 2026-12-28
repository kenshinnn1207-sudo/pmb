@extends('layouts.app')
@section('judul', 'Dashboard')
@section('isi')
<h2>Assalamu'alaikum, {{ auth()->user()->name }}</h2>

@if (! $p)
    <div class="kartu">
        <p>Langkah 1: isi formulir pendaftaran.</p>
        <a class="tombol" href="{{ route('formulir') }}">Isi Formulir</a>
    </div>
@else
    <div class="kartu">
        <p>Status: <span class="status">{{ config('pmb.status')[$p->status] }}</span></p>
        @if ($p->catatan)<p class="pesan salah">Catatan panitia: {{ $p->catatan }}</p>@endif
        @if ($p->nomor)
            <p>Nomor pendaftaran <b>{{ $p->nomor }}</b> ({{ $p->gelombang->nama }}), biaya masuk
               {{ \App\Models\Gelombang::rupiah($p->gelombang->biaya_masuk) }}</p>
            <a class="tombol" href="{{ route('bukti') }}">Cetak Bukti Daftar</a>
        @endif
        @if ($p->bisaDiubah())<a class="tombol emas" href="{{ route('formulir') }}">Ubah Formulir</a>@endif
    </div>

    <h3>Berkas <small>(JPG, PNG, atau PDF; foto hanya JPG/PNG; maks. 2 MB)</small></h3>
    @foreach (config('pmb.berkas') as $jenis => [$label, $wajib])
        @php($ada = $p->berkas->firstWhere('jenis', $jenis))
        <div class="kartu baris">
            <div>
                <b>{{ $label }}</b> @if ($wajib)<span class="wajib">wajib</span>@endif<br>
                @if ($ada)<a href="{{ route('berkas.lihat', $ada) }}" target="_blank">Sudah diunggah, lihat</a>@else Belum ada @endif
            </div>
            @if ($p->bisaDiubah() || in_array($jenis, ['ijazah', 'skl', 'bukti_bayar']))
                <form method="post" action="{{ route('berkas.unggah') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="jenis" value="{{ $jenis }}">
                    <input type="file" name="file" required accept="{{ str_starts_with($jenis, 'foto_') ? '.jpg,.jpeg,.png' : '.jpg,.jpeg,.png,.pdf' }}">
                    <button class="tombol">Unggah</button>
                </form>
            @endif
        </div>
    @endforeach

    @if ($p->bisaDiubah())
        <form method="post" action="{{ route('kirim') }}" class="kartu" onsubmit="return confirm('Kirim pendaftaran? Data tidak bisa diubah setelah dikirim.')">
            @csrf
            @unless ($aktif || $p->gelombang_id)<p>Belum ada gelombang yang dibuka. Anda bisa menyiapkan data dan mengirimnya nanti.</p>@endunless
            <button class="tombol emas">Kirim Pendaftaran</button>
        </form>
    @endif
@endif
@endsection
