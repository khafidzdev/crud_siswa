<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $fillable = [
        'nisn',
        'nama',
        'kelas',
        'jurusan',
    ];

    protected $casts = [
        'nisn' => 'string',
        'nama' => 'string',
        'kelas' => 'string',
        'jurusan' => 'string',
    ];
}
