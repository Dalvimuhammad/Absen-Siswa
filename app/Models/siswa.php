<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class siswa extends Model
{
    protected $fillable = [
        'siswa_id',
        'tanggal',
        'waktu'
    ];
}
