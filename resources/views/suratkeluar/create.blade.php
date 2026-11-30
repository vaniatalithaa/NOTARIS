@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/suratkeluar-create.css') }}">

<div class="sk-create-layout">

    {{-- =====================================================
         SIDEBAR NOTARIS
         ===================================================== --}}
    <aside class="sk-sidebar">

        {{-- LOGO --}}
        <div class="sk-sidebar-header">

            <div class="sk-logo-box">
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="Logo"
                >
            </div>

            <h2>
                KANTOR<br>
                NOTARIS
            </h2>

            <p>
                YATUN NURYATI,<br>
                S.H., M.Kn.
            </p>

        </div>


        {{-- MENU --}}
        <nav class="sk-menu">

            {{-- DASHBOARD --}}
            <a
                href="{{ route('dashboard.notaris') }}"
                class="sk-menu-item"
            >
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>


            {{-- SURAT MASUK --}}
            <a
                href="{{ route('suratmasuk.index') }}"
                class="sk-menu-item"
            >
                <i class="fa-solid fa-inbox"></i>
                <span>Surat Masuk</span>
            </a>


            {{-- SURAT KELUAR --}}
            <a
                href="{{ route('suratkeluar.index') }}"
                class="sk-menu-item active"
            >
                <i class="fa-solid fa-file-export"></i>
                <span>Surat Keluar</span>
            </a>


            {{-- DATA KLIEN --}}
            <a
                href="{{ route('klien.index') }}"
                class="sk-menu-item"
            >
                <i class="fa-solid fa-users"></i>
                <span>Data Klien</span>
            </a>


            {{-- ARSIP --}}
            <a
                href="{{ route('arsip') }}"
                class="sk-menu-item"
            >
                <i class="fa-solid fa-box-archive"></i>
                <span>Arsip Dokumen</span>
            </a>


            {{-- LAPORAN --}}
            <a
                href="{{ route('laporan') }}"
                class="sk-menu-item"
            >
                <i class="fa-solid fa-file-lines"></i>
                <span>Laporan</span>
            </a>

        </nav>

    </aside>



    {{-- =====================================================
         KONTEN UTAMA
         ===================================================== --}}
    <main class="sk-create-content">

        <div class="sk-create-card">

            {{-- HEADER --}}
            <div class="sk-create-header">

                <h1>
                    Tambah Surat Keluar
                </h1>

                <p>
                    Masukkan informasi surat keluar baru.
                </p>

            </div>


            {{-- FORM --}}
            <form
                action="{{ route('suratkeluar.store') }}"
                method="POST"
                class="sk-form"
            >

                @csrf


                {{-- =================================================
                     BARIS FORM
                     ================================================= --}}
                <div class="sk-form-grid">


                    {{-- NOMOR SURAT --}}
                    <div class="sk-form-group">

                        <label for="nomor_surat">
                            Nomor Surat
                        </label>

                        <input
                            type="text"
                            id="nomor_surat"
                            name="nomor_surat"
                            value="{{ old('nomor_surat') }}"
                            placeholder="Masukkan nomor surat"
                            required
                        >

                    </div>


                    {{-- TANGGAL SURAT --}}
                    <div class="sk-form-group">

                        <label for="tanggal_surat">
                            Tanggal Surat
                        </label>

                        <input
                            type="date"
                            id="tanggal_surat"
                            name="tanggal_surat"
                            value="{{ old('tanggal_surat') }}"
                            required
                        >

                    </div>


                    {{-- PERIHAL --}}
                    <div class="sk-form-group">

                        <label for="perihal">
                            Perihal
                        </label>

                        <input
                            type="text"
                            id="perihal"
                            name="perihal"
                            value="{{ old('perihal') }}"
                            placeholder="Masukkan perihal surat"
                            required
                        >

                    </div>


                    {{-- ALAMAT PENGIRIMAN --}}
                    <div class="sk-form-group">

                        <label for="alamat_pengiriman">
                            Alamat Pengiriman
                        </label>

                        <input
                            type="text"
                            id="alamat_pengiriman"
                            name="alamat_pengiriman"
                            value="{{ old('alamat_pengiriman') }}"
                            placeholder="Masukkan alamat pengiriman"
                            required
                        >

                    </div>


                    {{-- NAMA PETUGAS --}}
                    <div class="sk-form-group">

                        <label for="nama_petugas">
                            Nama Petugas
                        </label>

                        <input
                            type="text"
                            id="nama_petugas"
                            name="nama_petugas"
                            value="{{ old('nama_petugas') }}"
                            placeholder="Masukkan nama petugas"
                            required
                        >

                    </div>


                    {{-- STATUS --}}
                    <div class="sk-form-group">

                        <label for="status_pengiriman">
                            Status Pengiriman
                        </label>

                        <select
                            id="status_pengiriman"
                            name="status_pengiriman"
                            required
                        >

                            <option value="">
                                Pilih status
                            </option>

                            <option
                                value="Draft"
                                {{ old('status_pengiriman') == 'Draft' ? 'selected' : '' }}
                            >
                                Draft
                            </option>

                            <option
                                value="Diproses"
                                {{ old('status_pengiriman') == 'Diproses' ? 'selected' : '' }}
                            >
                                Diproses
                            </option>

                            <option
                                value="Terkirim"
                                {{ old('status_pengiriman') == 'Terkirim' ? 'selected' : '' }}
                            >
                                Terkirim
                            </option>

                        </select>

                    </div>

                </div>



                {{-- =================================================
                     BUTTON
                     ================================================= --}}
                <div class="sk-form-actions">

                    <a
                        href="{{ route('suratkeluar.index') }}"
                        class="sk-btn-batal"
                    >
                        Batal
                    </a>


                    <button
                        type="submit"
                        class="sk-btn-simpan"
                    >

                        <i class="fa-solid fa-floppy-disk"></i>

                        Simpan Surat

                    </button>

                </div>

            </form>

        </div>

    </main>

</div>

@endsection