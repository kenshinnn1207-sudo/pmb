@extends('layouts.app')
@section('judul', 'Buat Akun')
@section('isi')
<form method="post" action="{{ route('daftar') }}" class="kartu sempit">
    @csrf
    <h2>Buat Akun Pendaftar</h2>
    <label>Nama calon siswa<input name="name" value="{{ old('name') }}" required></label>
    <label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
    <label>Kata sandi (min. 8 karakter)<input type="password" name="password" required></label>
    <label>Ulangi kata sandi<input type="password" name="password_confirmation" required></label>
    <button class="tombol">Buat Akun</button>
</form>
@endsection
