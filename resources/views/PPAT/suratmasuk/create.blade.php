@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/ppatsuratmasuk-create.css') }}">

<div class="ppat-create-wrapper">

    {{-- =========================================================
         SIDEBAR PPAT
         ========================================================= --}}
    <aside class="ppat-create-sidebar">

        <div class="ppat-create-sidebar-header">

            {{-- LOGO --}}
            <div class="ppat-create-logo-box">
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


        {{-- =====================================================
             MENU SIDEBAR
             ===================================================== --}}
        <nav class="ppat-create-menu">

            <a href="{{ route('dashboard.ppat') }}">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>


            <a
                href="{{ route('ppat.suratmasuk.index') }}"
                class="active"
            >
                <i class="fa-solid fa-inbox"></i>
                <span>Surat Masuk</span>
            </a>


            <a href="#">
                <i class="fa-solid fa-file-export"></i>
                <span>Surat Keluar</span>
            </a>


            <a href="#">
                <i class="fa-solid fa-users"></i>
                <span>Data Klien</span>
            </a>

            <a href="#">
                <i class="fa-solid fa-box-archive"></i>
                <span>Arsip Dokumen</span>
            </a>


            <a href="#">
                <i class="fa-solid fa-file-lines"></i>
                <span>Laporan</span>
            </a>

        </nav>

    </aside>


    {{-- =========================================================
         CONTENT
         ========================================================= --}}
    <main class="ppat-create-content">


        {{-- =====================================================
             JUDUL
             ===================================================== --}}
        <div class="ppat-create-page-header">

            <h1>
                Tambah Surat Masuk
            </h1>

        </div>


        {{-- =====================================================
             CARD FORM
             ===================================================== --}}
        <div class="ppat-create-card">


            {{-- =================================================
                 FORM
                 ================================================= --}}
            <form
                action="{{ route('ppat.suratmasuk.store') }}"
                method="POST"
            >

                @csrf


                {{-- =================================================
                     BARIS 1
                     ================================================= --}}
                <div class="ppat-form-grid">


                    {{-- TANGGAL BERKAS --}}
                    <div class="ppat-form-group">

                        <label for="tanggal_berkas">
                            Tanggal Berkas
                        </label>

                        <input
                            type="date"
                            id="tanggal_berkas"
                            name="tanggal_berkas"
                            value="{{ old('tanggal_berkas', date('Y-m-d')) }}"
                            required
                        >

                        @error('tanggal_berkas')
                            <small class="ppat-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                    {{-- NAMA PEMOHON --}}
                    <div class="ppat-form-group">

                        <label for="nama_pemohon">
                            Nama Pemohon
                        </label>

                        <input
                            type="text"
                            id="nama_pemohon"
                            name="nama_pemohon"
                            value="{{ old('nama_pemohon') }}"
                            placeholder="Masukkan nama pemohon"
                            required
                        >

                        @error('nama_pemohon')
                            <small class="ppat-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                    {{-- DATA BERKAS --}}
                    <div class="ppat-form-group">

                        <label for="data_berkas">
                            Data Berkas
                        </label>

                        <input
                            type="text"
                            id="data_berkas"
                            name="data_berkas"
                            value="{{ old('data_berkas') }}"
                            placeholder="Masukkan data berkas"
                            required
                        >

                        @error('data_berkas')
                            <small class="ppat-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                    {{-- DIPEROLEH DARI --}}
                    <div class="ppat-form-group">

                        <label for="diperoleh_dari">
                            Diperoleh Dari
                        </label>

                        <input
                            type="text"
                            id="diperoleh_dari"
                            name="diperoleh_dari"
                            value="{{ old('diperoleh_dari') }}"
                            placeholder="Masukkan sumber berkas"
                            required
                        >

                        @error('diperoleh_dari')
                            <small class="ppat-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                </div>


                {{-- =================================================
                     BARIS 2
                     ================================================= --}}
                <div class="ppat-form-grid">


                    {{-- PROSES --}}
                    <div class="ppat-form-group">

                        <label for="proses">
                            Proses
                        </label>

                        <input
                            type="text"
                            id="proses"
                            name="proses"
                            value="{{ old('proses') }}"
                            placeholder="Masukkan proses"
                            required
                        >

                        @error('proses')
                            <small class="ppat-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                    {{-- DANA MASUK --}}
                    <div class="ppat-form-group">

                        <label for="dana_masuk">
                            Dana Masuk
                        </label>

                        <input
                            type="number"
                            id="dana_masuk"
                            name="dana_masuk"
                            value="{{ old('dana_masuk', 0) }}"
                            placeholder="Rp 0"
                            min="0"
                            step="1"
                        >

                        @error('dana_masuk')
                            <small class="ppat-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                    {{-- DANA KELUAR --}}
                    <div class="ppat-form-group">

                        <label for="dana_keluar">
                            Dana Keluar
                        </label>

                        <input
                            type="number"
                            id="dana_keluar"
                            name="dana_keluar"
                            value="{{ old('dana_keluar', 0) }}"
                            placeholder="Rp 0"
                            min="0"
                            step="1"
                        >

                        @error('dana_keluar')
                            <small class="ppat-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                    {{-- KETERANGAN --}}
                    <div class="ppat-form-group">

                        <label for="keterangan">
                            Keterangan
                        </label>

                        <input
                            type="text"
                            id="keterangan"
                            name="keterangan"
                            value="{{ old('keterangan') }}"
                            placeholder="Masukkan keterangan"
                        >

                        @error('keterangan')
                            <small class="ppat-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                </div>


                {{-- =================================================
                     BUTTON
                     ================================================= --}}
                <div class="ppat-form-actions">


                    {{-- KEMBALI --}}
                    <a
                        href="{{ route('ppat.suratmasuk.index') }}"
                        class="ppat-btn-kembali"
                    >
                        Kembali
                    </a>


                    {{-- SIMPAN --}}
                    <button
                        type="submit"
                        class="ppat-btn-simpan"
                    >

                        <i class="fa-solid fa-floppy-disk"></i>

                        Simpan

                    </button>

                </div>


            </form>

        </div>

    </main>

</div>

@endsection