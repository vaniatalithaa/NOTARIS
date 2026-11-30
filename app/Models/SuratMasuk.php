<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratMasuk extends Model
{
    protected $table = 'surat_masuks';

    protected $fillable = [
        'tanggal_berkas',
        'nama_pemohon',
        'data_berkas',
        'diperoleh_dari',
        'proses',
        'dana_masuk',
        'dana_keluar',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_berkas' => 'date',
        'dana_masuk' => 'float',
        'dana_keluar' => 'float',
    ];
}