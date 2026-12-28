@extends('layouts.app')
@section('judul', 'Masuk')
@section('isi')
<form method="post" action="{{ route('login') }}" class="kartu sempit">
    @csrf
    <h2>Masuk</h2>
    <label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
    <label>Kata sandi<input type="password" name="password" required></label>
    <label class="cek"><input type="checkbox" name="ingat" value="1"> Ingat saya</label>
    <button class="tombol">Masuk</button>
    <p><small>Lupa kata sandi? Hubungi panitia.</small></p>
</form>
@endsection
