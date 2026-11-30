@extends('layouts.app')

<link rel="stylesheet" href="{{ asset('css/ppat-suratkeluar-show.css') }}">

@section('content')

<div class="ppat-suratkeluar-show-wrapper">

    {{-- =====================================================
         SIDEBAR
         ===================================================== --}}
    <aside class="ppat-suratkeluar-show-sidebar">

        <div class="ppat-suratkeluar-show-sidebar-header">

            {{-- LOGO --}}
            <div class="ppat-suratkeluar-show-logo-box">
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
        <nav class="ppat-suratkeluar-show-menu">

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
    <main class="ppat-suratkeluar-show-content">


        {{-- =================================================
             HEADER
             ================================================= --}}
        <div class="ppat-suratkeluar-show-page-header">

            <h1>
                Detail Surat Keluar
            </h1>

            <p>
                Informasi lengkap surat keluar PPAT.
            </p>

        </div>



        {{-- =================================================
             CARD DETAIL
             ================================================= --}}
        <div class="ppat-suratkeluar-show-card">


            {{-- =================================================
                 DETAIL SURAT
                 ================================================= --}}
            <div class="ppat-suratkeluar-show-data">


                {{-- NOMOR SURAT --}}
                <div class="ppat-suratkeluar-show-row">

                    <div class="ppat-suratkeluar-show-label">
                        Nomor Surat
                    </div>

                    <div class="ppat-suratkeluar-show-value">
                        {{ $surat->nomor_surat ?? '-' }}
                    </div>

                </div>



                {{-- TANGGAL SURAT --}}
                <div class="ppat-suratkeluar-show-row">

                    <div class="ppat-suratkeluar-show-label">
                        Tanggal Surat
                    </div>

                    <div class="ppat-suratkeluar-show-value">

                        @if($surat->tanggal_surat)

                            {{ \Carbon\Carbon::parse($surat->tanggal_surat)->locale('id')->translatedFormat('d F Y') }}

                        @else

                            -

                        @endif

                    </div>

                </div>



                {{-- ALAMAT PENGIRIMAN --}}
                <div class="ppat-suratkeluar-show-row">

                    <div class="ppat-suratkeluar-show-label">
                        Alamat Pengiriman
                    </div>

                    <div class="ppat-suratkeluar-show-value">
                        {{ $surat->alamat_pengiriman ?? '-' }}
                    </div>

                </div>



                {{-- PERIHAL --}}
                <div class="ppat-suratkeluar-show-row">

                    <div class="ppat-suratkeluar-show-label">
                        Perihal
                    </div>

                    <div class="ppat-suratkeluar-show-value">
                        {{ $surat->perihal ?? '-' }}
                    </div>

                </div>



                {{-- NAMA PETUGAS --}}
                <div class="ppat-suratkeluar-show-row">

                    <div class="ppat-suratkeluar-show-label">
                        Nama Petugas
                    </div>

                    <div class="ppat-suratkeluar-show-value">
                        {{ $surat->nama_petugas ?? '-' }}
                    </div>

                </div>



                {{-- STATUS PENGIRIMAN --}}
                <div class="ppat-suratkeluar-show-row">

                    <div class="ppat-suratkeluar-show-label">
                        Status Pengiriman
                    </div>

                    <div class="ppat-suratkeluar-show-value">

                        {{ $surat->status_pengiriman ?? '-' }}

                    </div>

                </div>


            </div>



            {{-- =================================================
                 BUTTON KEMBALI
                 ================================================= --}}
            <div class="ppat-suratkeluar-show-actions">

                <a
                    href="{{ route('ppat.suratkeluar.index') }}"
                    class="ppat-suratkeluar-show-btn-back"
                >

                    <i class="fa-solid fa-arrow-left"></i>

                    Kembali

                </a>

            </div>


        </div>

    </main>

</div>

@endsection
