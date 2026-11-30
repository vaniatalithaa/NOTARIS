<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

   <title>Edit Surat Keluar</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f6fa;
        margin: 0;
        padding: 40px;
    }

    .container {
        max-width: 900px;
        margin: auto;
        background: white;
        padding: 35px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }

    h1 {
        color: #173d73;
        margin-bottom: 30px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        color: #173d73;
    }

    input,
    select {
        width: 100%;
        padding: 12px;
        margin-bottom: 20px;
        border: 1px solid #ddd;
        border-radius: 8px;
        box-sizing: border-box;
    }

    .button-area {
        display: flex;
        gap: 15px;
        margin-top: 10px;
    }

    .btn {
        padding: 12px 25px;
        border: none;
        border-radius: 8px;
        text-decoration: none;
        cursor: pointer;
        font-size: 15px;
    }

    .btn-simpan {
        background: #173d73;
        color: white;
    }

    .btn-simpan:hover {
        background: #0d2c59;
    }

    .btn-kembali {
        background: #ccc;
        color: black;
    }

    .btn-kembali:hover {
        background: #bbb;
    }

    .error-box {
        background: #ffe5e5;
        color: #b00020;
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    @media (max-width: 600px) {
        body { padding: 16px; }
        .container { padding: 20px 16px; border-radius: 11px; }
        h1 { margin-bottom: 22px; font-size: 25px; }
        .button-area { flex-direction: column-reverse; gap: 10px; }
        .btn { width: 100%; text-align: center; }
    }
</style>


<div class="container">

    <h1>Edit Surat Keluar</h1>


    {{-- ERROR VALIDASI --}}
    @if ($errors->any())

        <div class="error-box">

            <ul style="margin: 0; padding-left: 20px;">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- FORM EDIT --}}
    <form
        action="{{ route('suratkeluar.update', $surat->id) }}"
        method="POST"
    >

        @csrf
        @method('PUT')


        {{-- NOMOR SURAT --}}
        <label for="nomor_surat">
            Nomor Surat
        </label>

        <input
            type="text"
            id="nomor_surat"
            name="nomor_surat"
            value="{{ old('nomor_surat', $surat->nomor_surat) }}"
            required
        >


        {{-- TANGGAL SURAT --}}
        <label for="tanggal_surat">
            Tanggal Surat
        </label>

        <input
            type="date"
            id="tanggal_surat"
            name="tanggal_surat"
            value="{{ old('tanggal_surat', $surat->tanggal_surat) }}"
            required
        >


        {{-- PERIHAL --}}
        <label for="perihal">
            Perihal
        </label>

        <input
            type="text"
            id="perihal"
            name="perihal"
            value="{{ old('perihal', $surat->perihal) }}"
            required
        >


        {{-- ALAMAT PENGIRIMAN --}}
        <label for="alamat_pengiriman">
            Alamat Pengiriman
        </label>

        <input
            type="text"
            id="alamat_pengiriman"
            name="alamat_pengiriman"
            value="{{ old('alamat_pengiriman', $surat->alamat_pengiriman) }}"
            required
        >


        {{-- NAMA PETUGAS --}}
        <label for="nama_petugas">
            Nama Petugas
        </label>

        <input
            type="text"
            id="nama_petugas"
            name="nama_petugas"
            value="{{ old('nama_petugas', $surat->nama_petugas) }}"
            required
        >


        {{-- STATUS --}}
        <label for="status_pengiriman">
            Status Pengiriman
        </label>

        <select
            id="status_pengiriman"
            name="status_pengiriman"
            required
        >

            <option value="Draf"
                {{ old('status_pengiriman', $surat->status_pengiriman) == 'Draf' ? 'selected' : '' }}>
                Draf
            </option>

            <option value="Diproses"
                {{ old('status_pengiriman', $surat->status_pengiriman) == 'Diproses' ? 'selected' : '' }}>
                Diproses
            </option>

            <option value="Terkirim"
                {{ old('status_pengiriman', $surat->status_pengiriman) == 'Terkirim' ? 'selected' : '' }}>
                Terkirim
            </option>

        </select>


        {{-- BUTTON --}}
        <div class="button-area">

            <a
                href="{{ route('suratkeluar.index') }}"
                class="btn btn-kembali"
            >
                ← Kembali
            </a>

            <button
                type="submit"
                class="btn btn-simpan"
            >
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>
