<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpatSuratKeluar extends Model
{
    use HasFactory;

    protected $table = 'surat_keluars';

    protected $fillable = [
        'nomor_surat',
        'tanggal_surat',
        'perihal',
        'alamat_pengiriman',
        'nama_petugas',
        'status_pengiriman',
        'jenis',
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
    ];
}