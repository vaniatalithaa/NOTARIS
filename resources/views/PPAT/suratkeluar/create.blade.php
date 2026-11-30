@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/ppat-suratkeluar.css') }}">

<div class="ppat-sk-page">

    <!-- SIDEBAR -->
    <aside class="ppat-sk-sidebar">

        <!-- LOGO -->
        <div class="ppat-sk-brand">

            <div class="ppat-sk-logo">
                <i class="fa-solid fa-scale-balanced"></i>
            </div>

            <h2>
                KANTOR<br>
                PPAT
            </h2>

            <p>
                YATUN NURYATI,<br>
                S.H., M.Kn.
            </p>

        </div>


        <!-- MENU -->
        <nav class="ppat-sk-menu">

            <a href="{{ route('dashboard.ppat') }}">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('ppat.suratmasuk.index') }}">
                <i class="fa-solid fa-inbox"></i>
                <span>Surat Masuk</span>
            </a>

            <a href="{{ route('ppat.suratkeluar.index') }}" class="active">
                <i class="fa-solid fa-file-export"></i>
                <span>Surat Keluar</span>
            </a>

            <a href="{{ route('ppat.klien.index') }}">
                <i class="fa-solid fa-users"></i>
                <span>Data Klien</span>
            </a>

            <a href="{{ route('ppat.arsip.index') }}">
                <i class="fa-solid fa-box-archive"></i>
                <span>Arsip Dokumen</span>
            </a>

        </nav>

    </aside>


    <!-- CONTENT -->
    <main class="ppat-sk-content">

        <div class="ppat-sk-card">

            <!-- JUDUL -->
            <div class="ppat-sk-title">

                <h1>Tambah Surat Keluar</h1>

                <p>
                    Masukkan informasi surat keluar baru.
                </p>

            </div>


            <!-- FORM -->
            <form
                action="{{ route('ppat.suratkeluar.store') }}"
                method="POST"
                class="ppat-sk-form"
            >

                @csrf


                <!-- BARIS 1 -->
                <div class="ppat-sk-grid">

                    <!-- NOMOR SURAT -->
                    <div class="ppat-sk-field">

                        <label for="nomor_surat">
                            Nomor Surat
                        </label>

                        <input
                            type="text"
                            id="nomor_surat"
                            name="nomor_surat"
                            placeholder="Masukkan nomor surat"
                            value="{{ old('nomor_surat') }}"
                            required
                        >

                    </div>


                    <!-- TANGGAL -->
                    <div class="ppat-sk-field">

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


                    <!-- PERIHAL -->
                    <div class="ppat-sk-field">

                        <label for="perihal">
                            Perihal
                        </label>

                        <input
                            type="text"
                            id="perihal"
                            name="perihal"
                            placeholder="Masukkan perihal surat"
                            value="{{ old('perihal') }}"
                            required
                        >

                    </div>


                    <!-- ALAMAT -->
                    <div class="ppat-sk-field">

                        <label for="alamat_pengiriman">
                            Alamat Pengiriman
                        </label>

                        <input
                            type="text"
                            id="alamat_pengiriman"
                            name="alamat_pengiriman"
                            placeholder="Masukkan alamat pengiriman"
                            value="{{ old('alamat_pengiriman') }}"
                            required
                        >

                    </div>


                    <!-- NAMA PETUGAS -->
                    <div class="ppat-sk-field">

                        <label for="nama_petugas">
                            Nama Petugas
                        </label>

                        <input
                            type="text"
                            id="nama_petugas"
                            name="nama_petugas"
                            placeholder="Masukkan nama petugas"
                            value="{{ old('nama_petugas') }}"
                            required
                        >

                    </div>


                    <!-- STATUS -->
                    <div class="ppat-sk-field">

                        <label for="status_pengiriman">
                            Status Pengiriman
                        </label>

                        <select
                            id="status_pengiriman"
                            name="status_pengiriman"
                            required
                        >

                            <option value="" disabled selected>
                                Pilih status
                            </option>

                            <option value="Draf">
                                Draf
                            </option>

                            <option value="Diproses">
                                Diproses
                            </option>

                            <option value="Terkirim">
                                Terkirim
                            </option>

                        </select>

                    </div>

                </div>


                <!-- BUTTON -->
                <div class="ppat-sk-buttons">

                    <a
                        href="{{ route('ppat.suratkeluar.index') }}"
                        class="ppat-sk-btn-cancel"
                    >
                        Batal
                    </a>


                    <button
                        type="submit"
                        class="ppat-sk-btn-save"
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
