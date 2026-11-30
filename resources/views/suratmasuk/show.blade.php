@extends('layouts.app')

@section('content')

<div class="wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">

        <div class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">

            <h3>
                KANTOR <br>
                NOTARIS
            </h3>

            <small>
                YATUN NURYATI,<br>
                S.H., M.Kn.
            </small>
        </div>

        <ul>

            <!-- DASHBOARD -->
            <li>
                <a class="menu-link" href="{{ route('dashboard') }}">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- SURAT MASUK -->
            <li class="active">
                <a class="menu-link" href="{{ route('suratmasuk.index') }}">
                    <i class="fa-solid fa-inbox"></i>
                    <span>Surat Masuk</span>
                </a>
            </li>

            <!-- SURAT KELUAR -->
            <li>
                <a class="menu-link" href="{{ route('suratkeluar.index') }}">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>Surat Keluar</span>
                </a>
            </li>

            <!-- DATA KLIEN -->
            <li>
                <a class="menu-link" href="{{ route('klien.index') }}">
                    <i class="fa-solid fa-users"></i>
                    <span>Data Klien</span>
                </a>
            </li>
            
            <!-- ARSIP -->
            <li>
                <a class="menu-link" href="{{ route('arsip') }}">
                    <i class="fa-solid fa-box-archive"></i>
                    <span>Arsip Dokumen</span>
                </a>
            </li>

            <!-- LAPORAN -->
            <li>
                <a class="menu-link" href="{{ route('laporan') }}">
                    <i class="fa-solid fa-file"></i>
                    <span>Laporan</span>
                </a>
            </li>

        </ul>

    </div>


    <!-- CONTENT -->
    <div class="content">

        <h1>Detail Surat Masuk</h1>

        <div class="edit-container">

            <div class="edit-form-grid">

                <!-- TANGGAL BERKAS -->
                <div class="edit-group">
                    <label>Tanggal Berkas</label>

                    <input
                        type="text"
                        value="{{ $suratmasuk->tanggal_berkas }}"
                        readonly
                    >
                </div>


                <!-- NAMA PEMOHON -->
                <div class="edit-group">
                    <label>Nama Pemohon</label>

                    <input
                        type="text"
                        value="{{ $suratmasuk->nama_pemohon }}"
                        readonly
                    >
                </div>


                <!-- DATA BERKAS -->
                <div class="edit-group">
                    <label>Data Berkas</label>

                    <input
                        type="text"
                        value="{{ $suratmasuk->data_berkas }}"
                        readonly
                    >
                </div>


                <!-- DIPEROLEH DARI -->
                <div class="edit-group">
                    <label>Diperoleh Dari</label>

                    <input
                        type="text"
                        value="{{ $suratmasuk->diperoleh_dari }}"
                        readonly
                    >
                </div>


                <!-- PROSES -->
                <div class="edit-group">
                    <label>Proses</label>

                    <input
                        type="text"
                        value="{{ $suratmasuk->proses }}"
                        readonly
                    >
                </div>


                <!-- DANA MASUK -->
                <div class="edit-group">
                    <label>Dana Masuk</label>

                    <input
                        type="text"
                        value="Rp {{ number_format($suratmasuk->dana_masuk, 0, ',', '.') }}"
                        readonly
                    >
                </div>


                <!-- DANA KELUAR -->
                <div class="edit-group">
                    <label>Dana Keluar</label>

                    <input
                        type="text"
                        value="Rp {{ number_format($suratmasuk->dana_keluar, 0, ',', '.') }}"
                        readonly
                    >
                </div>


                <!-- KETERANGAN -->
                <div class="edit-group">
                    <label>Keterangan</label>

                    <input
                        type="text"
                        value="{{ $suratmasuk->keterangan }}"
                        readonly
                    >
                </div>

            </div>


            <!-- BUTTON -->
            <div class="edit-button-box">

                <a
                    href="{{ route('suratmasuk.index') }}"
                    class="edit-back-btn"
                >
                    Kembali
                </a>

            </div>

        </div>

    </div>

</div>

@endsection