@extends('layouts.app')

@section('content')
<section class="module-page client-form-page">
    <div class="module-heading module-heading-left"><span class="module-kicker">SURAT MASUK NOTARIS</span><h1>Tambah Surat Masuk</h1><p>Catat surat masuk dan informasi berkas secara lengkap.</p></div>
    <form action="{{ route('suratmasuk.store') }}" method="POST" class="form-card">
        @csrf
        <div class="form-grid-clean">
            <label>Tanggal Berkas<input type="date" name="tanggal_berkas" value="{{ old('tanggal_berkas', now()->toDateString()) }}" required></label>
            <label>Nama Pemohon<input type="text" name="nama_pemohon" value="{{ old('nama_pemohon') }}" placeholder="Masukkan nama pemohon" required></label>
            <label>Data Berkas<input type="text" name="data_berkas" value="{{ old('data_berkas') }}" placeholder="Masukkan data berkas" required></label>
            <label>Diperoleh Dari<input type="text" name="diperoleh_dari" value="{{ old('diperoleh_dari') }}" placeholder="Masukkan sumber berkas"></label>
            <label>Proses<input type="text" name="proses" value="{{ old('proses') }}" placeholder="Masukkan proses"></label>
            <label>Dana Masuk<input type="number" min="0" name="dana_masuk" value="{{ old('dana_masuk') }}" placeholder="0"></label>
            <label>Dana Keluar<input type="number" min="0" name="dana_keluar" value="{{ old('dana_keluar') }}" placeholder="0"></label>
            <label>Keterangan<input type="text" name="keterangan" value="{{ old('keterangan') }}" placeholder="Masukkan keterangan"></label>
        </div>
        <div class="form-actions"><a href="{{ route('suratmasuk.index') }}" class="secondary-action">Kembali</a><button class="primary-action" type="submit"><i class="fa-solid fa-floppy-disk"></i> Simpan Surat</button></div>
    </form>
</section>
@endsection
