@extends('layouts.app')

<link rel="stylesheet" href="{{ asset('css/ppat-klien-edit.css') }}">

@section('content')

<div class="ppat-klien-edit-wrapper">

    {{-- =====================================================
         SIDEBAR
         ===================================================== --}}
    <aside class="ppat-klien-edit-sidebar">

        <div class="ppat-klien-edit-sidebar-header">

            {{-- LOGO --}}
            <div class="ppat-klien-edit-logo-box">
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="Logo"
                >
            </div>

            {{-- NAMA KANTOR --}}
            <h2>
                KANTOR<br>
                PPAT
            </h2>

            {{-- NAMA PPAT --}}
            <p>
                YATUN NURYATI,<br>
                S.H., M.Kn.
            </p>

        </div>


        {{-- =================================================
             MENU SIDEBAR
             ================================================= --}}
        <nav class="ppat-klien-edit-menu">

            {{-- DASHBOARD --}}
            <a href="{{ route('dashboard.ppat') }}">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>

            {{-- SURAT MASUK --}}
            <a href="{{ route('ppat.suratmasuk.index') }}">
                <i class="fa-solid fa-inbox"></i>
                <span>Surat Masuk</span>
            </a>

            {{-- SURAT KELUAR --}}
            <a href="{{ route('ppat.suratkeluar.index') }}">
                <i class="fa-solid fa-file-export"></i>
                <span>Surat Keluar</span>
            </a>

            {{-- DATA KLIEN --}}
            <a
                href="{{ route('ppat.klien.index') }}"
                class="active"
            >
                <i class="fa-solid fa-users"></i>
                <span>Data Klien</span>
            </a>

            {{-- ARSIP --}}
            <a href="{{ route('ppat.arsip.index') }}">
                <i class="fa-solid fa-box-archive"></i>
                <span>Arsip Dokumen</span>
            </a>
        </nav>

    </aside>



    {{-- =====================================================
         CONTENT
         ===================================================== --}}
    <main class="ppat-klien-edit-content">


        {{-- =================================================
             HEADER
             ================================================= --}}
        <div class="ppat-klien-edit-page-header">

            <h1>Edit Data Klien PPAT</h1>

        </div>



        {{-- =================================================
             CARD FORM
             ================================================= --}}
        <div class="ppat-klien-edit-card">

            {{-- =================================================
                 FORM
                 ================================================= --}}
            <form
                action="{{ route('ppat.klien.update', $klien->id) }}"
                method="POST"
            >

                @csrf
                @method('PUT')


                {{-- =================================================
     TANGGAL
     ================================================= --}}
<div class="ppat-klien-edit-tanggal">

    <label for="tanggal">
        Tanggal
    </label>

    <input
        type="date"
        id="tanggal"
        name="tanggal"
        value="{{ old('tanggal', $klien->created_at ? \Carbon\Carbon::parse($klien->created_at)->format('Y-m-d') : '') }}"
        required
    >

    @error('tanggal')
        <small class="ppat-klien-edit-error">
            {{ $message }}
        </small>
    @enderror

</div>


                {{-- =================================================
                     FORM GRID
                     ================================================= --}}
                <div class="ppat-klien-edit-form-grid">


                    {{-- =================================================
                         NAMA KLIEN
                         ================================================= --}}
                    <div class="ppat-klien-edit-form-group">

                        <label for="nama">
                            Nama Klien
                        </label>

                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            value="{{ old('nama', $klien->nama) }}"
                            placeholder="Masukkan nama klien"
                            required
                        >

                        @error('nama')
                            <small class="ppat-klien-edit-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>



                    {{-- =================================================
                         NO IDENTITAS
                         ================================================= --}}
                    <div class="ppat-klien-edit-form-group">

                        <label for="nik">
                            No. Identitas / NIK
                        </label>

                        <input
                            type="text"
                            id="nik"
                            name="nik"
                            value="{{ old('nik', $klien->nik) }}"
                            placeholder="Masukkan NIK / nomor identitas"
                            required
                        >

                        @error('nik')
                            <small class="ppat-klien-edit-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>



                    {{-- =================================================
                         TELEPON
                         ================================================= --}}
                    <div class="ppat-klien-edit-form-group">

                        <label for="telepon">
                            Telepon
                        </label>

                        <input
                            type="text"
                            id="telepon"
                            name="telepon"
                            value="{{ old('telepon', $klien->telepon) }}"
                            placeholder="Masukkan nomor telepon"
                            required
                        >

                        @error('telepon')
                            <small class="ppat-klien-edit-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>



                    {{-- =================================================
                         JENIS LAYANAN
                         ================================================= --}}
                    <div class="ppat-klien-edit-form-group">

                        <label for="jenis_layanan">
                            Jenis Layanan
                        </label>

                        <input
                            type="text"
                            id="jenis_layanan"
                            name="jenis_layanan"
                            value="{{ old('jenis_layanan', $klien->jenis_layanan) }}"
                            placeholder="Masukkan jenis layanan"
                            required
                        >

                        @error('jenis_layanan')
                            <small class="ppat-klien-edit-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                </div>



                {{-- =================================================
                     BUTTON
                     ================================================= --}}
                <div class="ppat-klien-edit-actions">

                    {{-- KEMBALI --}}
                    <a
                        href="{{ route('ppat.klien.index') }}"
                        class="ppat-klien-edit-btn-kembali"
                    >
                        Kembali
                    </a>

                    {{-- SIMPAN --}}
                    <button
                        type="submit"
                        class="ppat-klien-edit-btn-simpan"
                    >

                        <i class="fa-solid fa-floppy-disk"></i>

                        Simpan Perubahan

                    </button>

                </div>


            </form>

        </div>

    </main>

</div>

@endsection
