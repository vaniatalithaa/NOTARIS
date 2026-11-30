@extends('layouts.app')

@section('content')
<section class="module-page report-page">
    <div class="module-heading">
        <span class="module-kicker">NOTARIS</span>
        <h1>Laporan Notaris</h1>
        <p>Generate laporan khusus data administrasi Kantor Notaris.</p>
    </div>
    <form action="{{ route('laporan.generate') }}" method="POST" class="report-card">
        @csrf
        <div class="report-grid">
            <label>Jenis laporan<select name="jenis" required><option value="surat_masuk">Surat Masuk Notaris</option><option value="surat_keluar">Surat Keluar Notaris</option><option value="klien">Data Klien Notaris</option></select></label>
            <div class="report-format-help"><strong>Pilih keluaran</strong><span>Gunakan salah satu tombol setelah memilih periode.</span></div>
            <label>Dari<input type="date" name="mulai" value="{{ old('mulai', now()->startOfMonth()->toDateString()) }}" required></label>
            <label>Sampai<input type="date" name="selesai" value="{{ old('selesai', now()->toDateString()) }}" required></label>
        </div>
        <div class="report-note"><i class="fa-solid fa-circle-info"></i> Khusus Notaris: PDF, Excel, dan cetak langsung hanya mengambil Surat Masuk, Surat Keluar, serta Klien Notaris. Data PPAT tidak akan ikut masuk.</div>
        <div class="report-format-actions">
            <button class="primary-action" type="submit" name="format" value="pdf"><i class="fa-solid fa-file-pdf"></i> Unduh PDF</button>
            <button class="secondary-action report-excel" type="submit" name="format" value="excel"><i class="fa-solid fa-file-excel"></i> Unduh Excel</button>
            <button class="secondary-action report-print" type="submit" name="format" value="print" formtarget="_blank"><i class="fa-solid fa-print"></i> Cetak Langsung</button>
        </div>
    </form>
</section>
@endsection
