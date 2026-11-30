<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Klien extends Model
{
    protected $fillable = [
        'nama',
        'nik',
        'telepon',
        'email',
        'jenis_layanan',
        'alamat',
    ];
}