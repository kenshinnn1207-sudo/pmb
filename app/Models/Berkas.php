<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berkas extends Model
{
    protected $table = 'berkas';

    protected $fillable = ['jenis', 'path'];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }
}
