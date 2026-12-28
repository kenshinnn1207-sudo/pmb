<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'PMB') - MA Fathul Hidayah</title>
    <link rel="stylesheet" href="{{ asset('css/pmb.css') }}">
</head>
<body>
<header class="atas">
    <a href="{{ route('beranda') }}" class="merek">MA Fathul Hidayah <small>PMB {{ config('pmb.tahun_ajaran') }}</small></a>
    <nav>
        @auth
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <form method="post" action="{{ route('keluar') }}">@csrf<button class="tautan">Keluar</button></form>
        @else
            <a href="{{ route('login') }}">Masuk</a>
            <a href="{{ route('daftar') }}" class="tombol emas">Daftar</a>
        @endauth
    </nav>
</header>
<main>
    @if (session('ok'))<p class="pesan ok">{{ session('ok') }}</p>@endif
    @if ($errors->any())
        <div class="pesan salah">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif
    @yield('isi')
</main>
<footer>{{ config('pmb.alamat') }}</footer>
</body>
</html>
