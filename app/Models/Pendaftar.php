<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftar extends Model
{
    protected $table = 'pendaftar';

    public const ISIAN = [
        'nama_lengkap', 'nisn', 'nik', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'alamat',
        'asal_sekolah', 'nama_ayah', 'nama_ibu', 'pekerjaan_ortu', 'wa_ortu', 'keterampilan', 'beasiswa',
    ];

    protected $fillable = self::ISIAN;

    protected $casts = ['tanggal_lahir' => 'date', 'dikirim_pada' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function gelombang()
    {
        return $this->belongsTo(Gelombang::class);
    }

    public function berkas()
    {
        return $this->hasMany(Berkas::class);
    }

    public function bisaDiubah(): bool
    {
        return in_array($this->status ?? 'draf', ['draf', 'perbaikan'], true);
    }

    public function berkasKurang(): array
    {
        $ada = $this->berkas()->pluck('jenis')->all();

        return collect(config('pmb.berkas'))
            ->filter(fn ($b, $jenis) => $b[1] && ! in_array($jenis, $ada, true))
            ->map(fn ($b) => $b[0])->values()->all();
    }
}
