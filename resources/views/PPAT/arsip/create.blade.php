@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/ppat-arsip-create.css') }}">

<div class="ppat-arsip-create-wrapper">

    <!-- =====================================================
         SIDEBAR PPAT
         ===================================================== -->

    <aside class="ppat-arsip-create-sidebar">

        <!-- LOGO -->
        <div class="ppat-arsip-create-sidebar-header">

            <div class="ppat-arsip-create-logo-box">
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="Logo"
                >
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


        <!-- =================================================
             MENU SIDEBAR
             ================================================= -->

        <nav class="ppat-arsip-create-menu">

            <!-- DASHBOARD -->
            <a href="{{ route('dashboard.ppat') }}">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>


            <!-- SURAT MASUK -->
            <a href="{{ route('ppat.suratmasuk.index') }}">
                <i class="fa-solid fa-inbox"></i>
                <span>Surat Masuk</span>
            </a>


            <!-- SURAT KELUAR -->
            <a href="{{ route('ppat.suratkeluar.index') }}">
                <i class="fa-solid fa-file-export"></i>
                <span>Surat Keluar</span>
            </a>


            <!-- DATA KLIEN -->
            <a href="{{ route('ppat.klien.index') }}">
                <i class="fa-solid fa-users"></i>
                <span>Data Klien</span>
            </a>


            <!-- ARSIP -->
            <a
                href="{{ route('ppat.arsip.index') }}"
                class="active"
            >
                <i class="fa-solid fa-box-archive"></i>
                <span>Arsip Dokumen</span>
            </a>


            <!-- LAPORAN -->
            <a href="{{ route('ppat.laporan.index') }}">
                <i class="fa-solid fa-file-lines"></i>
                <span>Laporan</span>
            </a>

        </nav>

    </aside>


    <!-- =====================================================
         CONTENT
         ===================================================== -->

    <main class="ppat-arsip-create-content">

        <!-- HEADER -->
        <div class="ppat-arsip-create-header">

            <h1>
                Tambah Arsip
            </h1>

        </div>


        <!-- =================================================
             FORM CARD
             ================================================= -->

        <div class="ppat-arsip-create-card">

            <form
                action="{{ route('ppat.arsip.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf


                <!-- KATEGORI -->
                <div class="form-group">

                    <label for="kategori">
                        Kategori
                    </label>

                    <input
                        type="text"
                        id="kategori"
                        name="kategori"
                        placeholder="Masukkan kategori..."
                        value="{{ old('kategori') }}"
                        required
                    >

                </div>


                <!-- NAMA DOKUMEN -->
                <div class="form-group">

                    <label for="nama_dokumen">
                        Nama Dokumen
                    </label>

                    <input
                        type="text"
                        id="nama_dokumen"
                        name="nama_dokumen"
                        placeholder="Masukkan nama dokumen..."
                        value="{{ old('nama_dokumen') }}"
                        required
                    >

                </div>


                <!-- TANGGAL -->
                <div class="form-group">

                    <label for="tanggal">
                        Tanggal
                    </label>

                    <input
                        type="date"
                        id="tanggal"
                        name="tanggal"
                        value="{{ old('tanggal') }}"
                        required
                    >

                </div>


                <!-- UPLOAD DOKUMEN -->
                <div class="form-group">

                    <label for="file">
                        Upload Dokumen
                    </label>

                    <input
                        type="file"
                        id="file"
                        name="file"
                        accept=".pdf,.doc,.docx"
                    >

                    <small class="file-info">
                        Format yang diperbolehkan: PDF, DOC, DOCX
                    </small>

                </div>


                <!-- BUTTON -->
                <div class="arsip-form-actions">

                    <a
                        href="{{ route('ppat.arsip.index') }}"
                        class="btn-batal"
                    >
                        <i class="fa-solid fa-arrow-left"></i>
                        Kembali
                    </a>


                    <button
                        type="submit"
                        class="btn-simpan"
                    >
                        <i class="fa-solid fa-floppy-disk"></i>
                        Simpan Arsip
                    </button>

                </div>

            </form>

        </div>

    </main>

</div>

@endsection