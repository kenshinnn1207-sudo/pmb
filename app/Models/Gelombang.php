<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gelombang extends Model
{
    protected $table = 'gelombang';

    protected $fillable = ['nama', 'mulai', 'selesai', 'biaya_formulir', 'biaya_masuk'];

    protected $casts = ['mulai' => 'date', 'selesai' => 'date'];

    public static function aktif(): ?self
    {
        $hariIni = now(config('pmb.zona'))->toDateString();

        return static::whereDate('mulai', '<=', $hariIni)->whereDate('selesai', '>=', $hariIni)->first();
    }

    public static function rupiah(?int $nilai): string
    {
        return match (true) {
            $nilai === null => 'Hubungi panitia',
            $nilai === 0 => 'Gratis',
            default => 'Rp'.number_format($nilai, 0, ',', '.'),
        };
    }
}
