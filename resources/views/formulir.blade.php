@extends('layouts.app')
@section('judul', 'Formulir')
@section('isi')
<form method="post" action="{{ route('formulir') }}" class="kartu">
    @csrf
    <h2>Formulir Pendaftaran</h2>
    <div class="dua">
        @foreach ([
            'nama_lengkap' => 'Nama lengkap', 'nisn' => 'NISN (10 angka)', 'nik' => 'NIK (16 angka)',
            'tempat_lahir' => 'Tempat lahir', 'tanggal_lahir' => 'Tanggal lahir', 'asal_sekolah' => 'Asal MTs/SMP',
            'nama_ayah' => 'Nama ayah', 'nama_ibu' => 'Nama ibu', 'pekerjaan_ortu' => 'Pekerjaan orang tua (opsional)',
            'wa_ortu' => 'No. WhatsApp orang tua',
        ] as $nama => $label)
            <label>{{ $label }}
                <input name="{{ $nama }}" type="{{ $nama === 'tanggal_lahir' ? 'date' : 'text' }}"
                    value="{{ old($nama, $nama === 'tanggal_lahir' ? $p->tanggal_lahir?->format('Y-m-d') : $p->$nama) }}"
                    @required($nama !== 'pekerjaan_ortu')>
            </label>
        @endforeach
        <label>Jenis kelamin
            <select name="jenis_kelamin" required>
                <option value="">Pilih</option>
                <option value="L" @selected(old('jenis_kelamin', $p->jenis_kelamin) === 'L')>Laki-laki</option>
                <option value="P" @selected(old('jenis_kelamin', $p->jenis_kelamin) === 'P')>Perempuan</option>
            </select>
        </label>
        <label>Program keterampilan
            <select name="keterampilan" required>
                <option value="">Pilih</option>
                @foreach (config('pmb.keterampilan') as $k)<option @selected(old('keterampilan', $p->keterampilan) === $k)>{{ $k }}</option>@endforeach
            </select>
        </label>
        <label>Pengajuan beasiswa (opsional)
            <select name="beasiswa">
                <option value="">Tidak mengajukan</option>
                @foreach (config('pmb.beasiswa') as $b)<option @selected(old('beasiswa', $p->beasiswa) === $b)>{{ $b }}</option>@endforeach
            </select>
        </label>
    </div>
    <label>Alamat lengkap<textarea name="alamat" rows="3" required>{{ old('alamat', $p->alamat) }}</textarea></label>
    <button class="tombol">Simpan</button>
</form>
@endsection
