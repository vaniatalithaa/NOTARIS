@extends('layouts.app')

@section('content')
<section class="module-page client-form-page">
    <div class="module-heading module-heading-left"><span class="module-kicker">DATA KLIEN</span><h1>Tambah Klien</h1><p>Tambahkan data klien Notaris dengan lengkap.</p></div>
    <form action="{{ route('klien.store') }}" method="POST" class="form-card">
        @csrf
        <div class="form-grid-clean">
            <label>Nama Klien<input type="text" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama klien" required></label>
            <label>No. Identitas / NIK<input type="text" name="nik" value="{{ old('nik') }}" placeholder="Masukkan NIK" required></label>
            <label>Telepon<input type="text" name="telepon" value="{{ old('telepon') }}" placeholder="Masukkan nomor telepon" required></label>
            <label>Email<input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email"></label>
            <label>Jenis Layanan<input type="text" name="jenis_layanan" value="{{ old('jenis_layanan') }}" placeholder="Contoh: Pembuatan akta" required></label>
            <label class="full-field">Alamat<textarea name="alamat" rows="4" placeholder="Masukkan alamat klien">{{ old('alamat') }}</textarea></label>
        </div>
        <div class="form-actions"><a href="{{ route('klien.index') }}" class="secondary-action">Kembali</a><button class="primary-action" type="submit"><i class="fa-solid fa-floppy-disk"></i> Simpan Klien</button></div>
    </form>
</section>
@endsection
