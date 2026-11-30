<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Arsip extends Model
{
    protected $table = 'arsips';

    protected $fillable = [
        'kategori',
        'nama_dokumen',
        'tanggal',
        'file',
        'ukuran',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];
}