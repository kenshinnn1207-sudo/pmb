@extends('layouts.app')
@section('judul', 'Bukti Pendaftaran')
@section('isi')
<div class="kartu">
    <h2>Bukti Pendaftaran PMB {{ config('pmb.tahun_ajaran') }}</h2>
    <table>
        <tr><th>Nomor</th><td>{{ $p->nomor }}</td></tr>
        <tr><th>Nama</th><td>{{ $p->nama_lengkap }}</td></tr>
        <tr><th>NISN</th><td>{{ $p->nisn }}</td></tr>
        <tr><th>Asal sekolah</th><td>{{ $p->asal_sekolah }}</td></tr>
        <tr><th>Keterampilan</th><td>{{ $p->keterampilan }}</td></tr>
        <tr><th>Gelombang</th><td>{{ $p->gelombang->nama }}</td></tr>
        <tr><th>Status</th><td>{{ config('pmb.status')[$p->status] }}</td></tr>
    </table>
    <p>Bawa bukti ini dan fotokopi berkas ke Pondok Pesantren Fathul Hidayah.</p>
    <button class="tombol sembunyi-cetak" onclick="window.print()">Cetak</button>
</div>
@endsection
