<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PpatSuratMasuk extends Model
{
    protected $table = 'ppat_surat_masuks';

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
}