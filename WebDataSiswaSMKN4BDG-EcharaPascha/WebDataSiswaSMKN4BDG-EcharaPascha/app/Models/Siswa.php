<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa_ujikom';

    protected $fillable = [
        'nis',
        'nama_siswa',
        'kota_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat_kota',
        'kecamatan',
        'foto',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];
}
