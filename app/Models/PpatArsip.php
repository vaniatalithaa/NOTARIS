<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpatArsip extends Model
{
    use HasFactory;

    protected $table = 'ppat_arsips';

    protected $fillable = [
        'kategori',
        'nama_dokumen',
        'tanggal',
        'file',
    ];
}