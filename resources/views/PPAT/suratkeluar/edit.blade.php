@extends('layouts.app')

<link rel="stylesheet" href="{{ asset('css/ppat-suratkeluar-edit.css') }}">

@section('content')

<div class="ppat-suratkeluar-edit-wrapper">

    {{-- =====================================================
         SIDEBAR
         ===================================================== --}}
    <aside class="ppat-suratkeluar-edit-sidebar">

        <div class="ppat-suratkeluar-edit-sidebar-header">

            {{-- LOGO --}}
            <div class="ppat-suratkeluar-edit-logo-box">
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
        <nav class="ppat-suratkeluar-edit-menu">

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
            <a
                href="{{ route('ppat.suratkeluar.index') }}"
                class="active"
            >
                <i class="fa-solid fa-file-export"></i>
                <span>Surat Keluar</span>
            </a>


            {{-- DATA KLIEN --}}
            <a href="{{ route('ppat.klien.index') }}">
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
    <main class="ppat-suratkeluar-edit-content">


        {{-- =================================================
             HEADER
             ================================================= --}}
        <div class="ppat-suratkeluar-edit-header">

            <h1>
                Edit Surat Keluar
            </h1>

        </div>



        {{-- =================================================
             CARD
             ================================================= --}}
        <div class="ppat-suratkeluar-edit-card">


            {{-- =================================================
                 FORM
                 ================================================= --}}
            <form
                action="{{ route('ppat.suratkeluar.update', $surat->id) }}"
                method="POST"
            >

                @csrf

                @method('PUT')


                {{-- =================================================
                     NOMOR SURAT
                     ================================================= --}}
                <div class="ppat-suratkeluar-edit-form-group">

                    <label for="nomor_surat">
                        Nomor Surat
                    </label>

                    <input
                        type="text"
                        id="nomor_surat"
                        name="nomor_surat"
                        value="{{ old('nomor_surat', $surat->nomor_surat) }}"
                        placeholder="Masukkan nomor surat"
                        required
                    >

                    @error('nomor_surat')
                        <small class="ppat-suratkeluar-edit-error">
                            {{ $message }}
                        </small>
                    @enderror

                </div>



                {{-- =================================================
                     TANGGAL SURAT
                     ================================================= --}}
                <div class="ppat-suratkeluar-edit-form-group">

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

                    @error('tanggal_surat')
                        <small class="ppat-suratkeluar-edit-error">
                            {{ $message }}
                        </small>
                    @enderror

                </div>



                {{-- =================================================
                     PERIHAL
                     ================================================= --}}
                <div class="ppat-suratkeluar-edit-form-group">

                    <label for="perihal">
                        Perihal
                    </label>

                    <input
                        type="text"
                        id="perihal"
                        name="perihal"
                        value="{{ old('perihal', $surat->perihal) }}"
                        placeholder="Masukkan perihal"
                        required
                    >

                    @error('perihal')
                        <small class="ppat-suratkeluar-edit-error">
                            {{ $message }}
                        </small>
                    @enderror

                </div>



                {{-- =================================================
                     ALAMAT PENGIRIMAN
                     ================================================= --}}
                <div class="ppat-suratkeluar-edit-form-group">

                    <label for="alamat_pengiriman">
                        Alamat Pengiriman
                    </label>

                    <input
                        type="text"
                        id="alamat_pengiriman"
                        name="alamat_pengiriman"
                        value="{{ old('alamat_pengiriman', $surat->alamat_pengiriman) }}"
                        placeholder="Masukkan alamat pengiriman"
                        required
                    >

                    @error('alamat_pengiriman')
                        <small class="ppat-suratkeluar-edit-error">
                            {{ $message }}
                        </small>
                    @enderror

                </div>



                {{-- =================================================
                     NAMA PETUGAS
                     ================================================= --}}
                <div class="ppat-suratkeluar-edit-form-group">

                    <label for="nama_petugas">
                        Nama Petugas
                    </label>

                    <input
                        type="text"
                        id="nama_petugas"
                        name="nama_petugas"
                        value="{{ old('nama_petugas', $surat->nama_petugas) }}"
                        placeholder="Masukkan nama petugas"
                        required
                    >

                    @error('nama_petugas')
                        <small class="ppat-suratkeluar-edit-error">
                            {{ $message }}
                        </small>
                    @enderror

                </div>



                {{-- =================================================
                     STATUS PENGIRIMAN
                     ================================================= --}}
                <div class="ppat-suratkeluar-edit-form-group">

                    <label for="status_pengiriman">
                        Status Pengiriman
                    </label>

                    <select
                        id="status_pengiriman"
                        name="status_pengiriman"
                        required
                    >

                        <option
                            value="Terkirim"
                            {{ old('status_pengiriman', $surat->status_pengiriman) == 'Terkirim' ? 'selected' : '' }}
                        >
                            Terkirim
                        </option>

                        <option
                            value="Belum Terkirim"
                            {{ old('status_pengiriman', $surat->status_pengiriman) == 'Belum Terkirim' ? 'selected' : '' }}
                        >
                            Belum Terkirim
                        </option>

                    </select>

                    @error('status_pengiriman')
                        <small class="ppat-suratkeluar-edit-error">
                            {{ $message }}
                        </small>
                    @enderror

                </div>



                {{-- =================================================
                     BUTTON
                     ================================================= --}}
                <div class="ppat-suratkeluar-edit-actions">


                    {{-- KEMBALI --}}
                    <a
                        href="{{ route('ppat.suratkeluar.index') }}"
                        class="ppat-suratkeluar-edit-btn-kembali"
                    >

                        <i class="fa-solid fa-arrow-left"></i>

                        Kembali

                    </a>



                    {{-- SIMPAN --}}
                    <button
                        type="submit"
                        class="ppat-suratkeluar-edit-btn-simpan"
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
