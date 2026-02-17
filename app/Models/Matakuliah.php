<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matakuliah extends Model
{
    protected $fillable = [
        'kode_mk',
        'nama_mk',
        'sks',
    ];

    public function mahasiswas()
    {
        return $this->hasMany(Mahasiswa::class, 'matakuliah_id');
    }
}
