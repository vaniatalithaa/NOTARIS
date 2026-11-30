@extends('layouts.app')

@section('content')

<div class="wrapper">

    {{-- =====================================================
         SIDEBAR PPAT
         ===================================================== --}}
    <div class="sidebar">

        {{-- LOGO --}}
        <div class="logo">

            <img
                src="{{ asset('images/logo.png') }}"
                alt="Logo"
            >

            <h3>
                KANTOR <br>
                PPAT
            </h3>

            <small>
                YATUN NURYATI,<br>
                S.H., M.Kn.
            </small>

        </div>


        {{-- =================================================
             MENU
             ================================================= --}}
        <ul>

            {{-- DASHBOARD --}}
            <li>
                <a
                    class="menu-link"
                    href="{{ route('dashboard.ppat') }}"
                >
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>
            </li>


            {{-- SURAT MASUK --}}
            <li>
                <a
                    class="menu-link"
                    href="{{ route('ppat.suratmasuk.index') }}"
                >
                    <i class="fa-solid fa-inbox"></i>
                    <span>Surat Masuk</span>
                </a>
            </li>


            {{-- SURAT KELUAR --}}
            <li>
                <a
                    class="menu-link"
                    href="{{ route('ppat.suratkeluar.index') }}"
                >
                    <i class="fa-solid fa-file-export"></i>
                    <span>Surat Keluar</span>
                </a>
            </li>


            {{-- DATA KLIEN --}}
            <li>
                <a
                    class="menu-link"
                    href="{{ route('ppat.klien.index') }}"
                >
                    <i class="fa-solid fa-users"></i>
                    <span>Data Klien</span>
                </a>
            </li>


            {{-- ARSIP DOKUMEN --}}
            <li class="active">
                <a
                    class="menu-link"
                    href="{{ route('ppat.arsip.index') }}"
                >
                    <i class="fa-solid fa-box-archive"></i>
                    <span>Arsip Dokumen</span>
                </a>
            </li>


            {{-- LAPORAN --}}
            <li>
                <a
                    class="menu-link"
                    href="{{ route('laporan') }}"
                >
                    <i class="fa-solid fa-file"></i>
                    <span>Laporan</span>
                </a>
            </li>

        </ul>

    </div>


    {{-- =====================================================
         CONTENT
         ===================================================== --}}
    <div class="content arsip-create-content">

        {{-- JUDUL --}}
        <h1>Tambah Arsip</h1>


        {{-- =================================================
             FORM TAMBAH ARSIP
             ================================================= --}}
        <div class="arsip-form-box">

            {{-- INI YANG PALING PENTING --}}
            <form
                action="{{ route('ppat.arsip.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf


                {{-- =================================================
                     KATEGORI
                     ================================================= --}}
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


                {{-- =================================================
                     NAMA DOKUMEN
                     ================================================= --}}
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


                {{-- =================================================
                     TANGGAL
                     ================================================= --}}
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


                {{-- =================================================
                     UPLOAD DOKUMEN
                     ================================================= --}}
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
                        Format yang diperbolehkan:
                        PDF, DOC, DOCX
                    </small>

                </div>


                {{-- =================================================
                     BUTTON
                     ================================================= --}}
                <div class="arsip-form-actions">

                    {{-- KEMBALI --}}
                    <a
                        href="{{ route('ppat.arsip.index') }}"
                        class="btn-batal"
                    >
                        <i class="fa-solid fa-arrow-left"></i>
                        Kembali
                    </a>


                    {{-- SIMPAN --}}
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

    </div>

</div>

@endsection