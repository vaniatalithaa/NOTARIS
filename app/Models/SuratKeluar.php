<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratKeluar extends Model
{
    protected $table = 'surat_keluars';

    protected $fillable = [
        'nomor_surat',
        'tanggal_surat',
        'tujuan',
        'perihal',
        'lampiran',
        'isi_singkat',
        'nama_petugas',
        'status_pengiriman',
        'alamat_pengiriman',
    ];
}