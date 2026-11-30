<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpatKlien extends Model
{
    use HasFactory;

    protected $table = 'ppat_kliens';

    protected $fillable = [
        'nama',
        'nik',
        'telepon',
        'jenis_layanan',
    ];
}