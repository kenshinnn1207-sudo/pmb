@extends('layouts.app')
@section('judul', 'Beranda')
@section('isi')
<section class="hero">
    <p class="label">Plus Keterampilan dan Riset &middot; Terakreditasi A</p>
    <h1>Penerimaan Murid Baru {{ config('pmb.tahun_ajaran') }}</h1>
    <p>Menjadi pusat lahirnya generasi santri unggul yang berilmu, berakhlak, berbudaya riset, terampil, berwawasan global, dan berjiwa pemimpin.</p>
    <p>{{ $aktif ? $aktif->nama.' sedang dibuka sampai '.$aktif->selesai->format('d-m-Y') : 'Pendaftaran mengikuti jadwal gelombang di bawah.' }}</p>
    <a class="tombol emas" href="{{ route('daftar') }}">Daftar Sekarang</a>
    <p><small>Seluruh siswa wajib mondok di Pondok Pesantren Fathul Hidayah.</small></p>
</section>

<h2>Waktu dan Biaya Pendaftaran</h2>
<div class="kisi">
    @foreach ($gelombang as $g)
        <div class="kartu">
            <h3>{{ $g->nama }}</h3>
            <p>{{ $g->mulai->format('d-m-Y') }} s.d. {{ $g->selesai->format('d-m-Y') }}</p>
            <p>Biaya pendaftaran: <b>{{ \App\Models\Gelombang::rupiah($g->biaya_formulir) }}</b></p>
            <p>Biaya masuk: <b>{{ \App\Models\Gelombang::rupiah($g->biaya_masuk) }}</b></p>
        </div>
    @endforeach
</div>

<h2>Program</h2>
<div class="kisi">
    @foreach ([
        'Unggulan' => ["Tahfidzul Qur'an", 'Tahfidz Alfiyah dan Baca Kitab Kuning', 'Mastering Bahasa Inggris dan Arab'],
        'Keterampilan' => config('pmb.keterampilan'),
        'Riset' => ['KIR (Karya Ilmiah Remaja)', 'OMI Riset'],
        'Penunjang' => ['Penguatan Program Unggulan', 'Kunjungan Industri dan Kampus', 'Student Spectacular Show', 'Expo Kampus dan Pendampingan Studi Lanjut PTN'],
        'Ekstrakurikuler' => ['Multimedia', 'Menjahit', 'Kepramukaan', 'KIR', 'Paskibra', 'Teater', 'Futsal'],
        'Beasiswa Santri Baru' => config('pmb.beasiswa'),
    ] as $judul => $butir)
        <div class="kartu"><h3>{{ $judul }}</h3><ul>@foreach ($butir as $b)<li>{{ $b }}</li>@endforeach</ul></div>
    @endforeach
</div>

<h2>Syarat Pendaftaran</h2>
<div class="kartu">
    <ul>
        <li>Mengisi formulir pendaftaran</li>
        <li>Surat pernyataan siap mengikuti aturan pesantren, bermaterai 10.000</li>
        <li>FC Ijazah MTs/SMP 4 lembar, atau SKL 2 lembar jika ijazah belum terbit</li>
        <li>Pas foto 3x4 berwarna 4 lembar dan hitam putih 4 lembar</li>
        <li>FC NISN 3 lembar, KK 3 lembar, Akta Kelahiran 3 lembar</li>
        <li>FC KIP 1 lembar (bagi yang memiliki)</li>
    </ul>
    <p><small>Berkas diunggah di sini; fotokopi diserahkan kepada panitia di pondok.</small></p>
</div>

<h2>Kontak Panitia</h2>
<div class="kisi">
    @foreach (config('pmb.kontak') as $k)
        <a class="kartu" href="https://wa.me/62{{ substr($k['wa'], 1) }}">{{ $k['nama'] }}<br><b>{{ $k['wa'] }}</b></a>
    @endforeach
</div>
@endsection
