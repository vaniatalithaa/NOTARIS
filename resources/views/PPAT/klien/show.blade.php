@extends('layouts.app')

<link rel="stylesheet" href="{{ asset('css/ppat-klien-show.css') }}">

@section('content')

<div class="ppat-klien-show-wrapper">

    {{-- =====================================================
         SIDEBAR
         ===================================================== --}}
    <aside class="ppat-klien-show-sidebar">

        <div class="ppat-klien-show-sidebar-header">

            {{-- LOGO --}}
            <div class="ppat-klien-show-logo-box">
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
        <nav class="ppat-klien-show-menu">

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
    <main class="ppat-klien-show-content">


        {{-- =================================================
             HEADER
             ================================================= --}}
        <div class="ppat-klien-show-page-header">

            <h1>
                Detail Data Klien PPAT
            </h1>

            <p>
                Informasi lengkap data klien PPAT.
            </p>

        </div>



        {{-- =================================================
             CARD DETAIL
             ================================================= --}}
        <div class="ppat-klien-show-card">


            {{-- =================================================
                 DATA KLIEN
                 ================================================= --}}
            <div class="ppat-klien-show-data">


                {{-- TANGGAL --}}
                <div class="ppat-klien-show-row">

                    <div class="ppat-klien-show-label">
                        Tanggal
                    </div>

                    <div class="ppat-klien-show-value">

                        @if($klien->created_at)

                            {{ \Carbon\Carbon::parse($klien->created_at)->locale('id')->translatedFormat('d F Y') }}

                        @else

                            -

                        @endif

                    </div>

                </div>



                {{-- NAMA KLIEN --}}
                <div class="ppat-klien-show-row">

                    <div class="ppat-klien-show-label">
                        Nama Klien
                    </div>

                    <div class="ppat-klien-show-value">
                        {{ $klien->nama ?? '-' }}
                    </div>

                </div>



                {{-- NO IDENTITAS --}}
                <div class="ppat-klien-show-row">

                    <div class="ppat-klien-show-label">
                        No. Identitas / NIK
                    </div>

                    <div class="ppat-klien-show-value">
                        {{ $klien->nik ?? '-' }}
                    </div>

                </div>



                {{-- TELEPON --}}
                <div class="ppat-klien-show-row">

                    <div class="ppat-klien-show-label">
                        Telepon
                    </div>

                    <div class="ppat-klien-show-value">
                        {{ $klien->telepon ?? '-' }}
                    </div>

                </div>



                {{-- JENIS LAYANAN --}}
                <div class="ppat-klien-show-row">

                    <div class="ppat-klien-show-label">
                        Jenis Layanan
                    </div>

                    <div class="ppat-klien-show-value">
                        {{ $klien->jenis_layanan ?? '-' }}
                    </div>

                </div>


            </div>



            {{-- =================================================
                 BUTTON
                 ================================================= --}}
            <div class="ppat-klien-show-actions">

                <a
                    href="{{ route('ppat.klien.index') }}"
                    class="ppat-klien-show-btn-back"
                >
                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali
                </a>

            </div>


        </div>

    </main>

</div>

@endsection
