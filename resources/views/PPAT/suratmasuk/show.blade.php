@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/ppatsuratmasuk.css') }}">

<div class="ppat-detail-page">

    {{-- =====================================================
         SIDEBAR PPAT
         ===================================================== --}}
    <aside class="klien-sidebar">

        <div class="klien-sidebar-header">

            <div class="klien-logo-box">
                <img src="{{ asset('images/logo.png') }}" alt="Logo">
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


        <nav class="klien-menu">

            <a href="{{ route('dashboard.ppat') }}">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('ppat.suratmasuk.index') }}" class="active">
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


    {{-- =====================================================
         CONTENT
         ===================================================== --}}
    <main class="klien-content">

        {{-- HEADER --}}
        <div class="klien-page-header">

            <h1>Detail Surat Masuk</h1>

        </div>


        {{-- =====================================================
             CARD DETAIL
             ===================================================== --}}
        <div class="ppat-detail-card">


            {{-- BARIS 1 --}}
            <div class="ppat-detail-grid">

                {{-- TANGGAL BERKAS --}}
                <div class="ppat-detail-field">

                    <label>Tanggal Berkas</label>

                    <div class="ppat-detail-input">

                        {{ $suratMasuk->tanggal_berkas
                            ? \Carbon\Carbon::parse($suratMasuk->tanggal_berkas)->locale('id')->translatedFormat('d F Y')
                            : '-' }}

                    </div>

                </div>


                {{-- NAMA PEMOHON --}}
                <div class="ppat-detail-field">

                    <label>Nama Pemohon</label>

                    <div class="ppat-detail-input">

                        {{ $suratMasuk->nama_pemohon ?? '-' }}

                    </div>

                </div>


                {{-- DATA BERKAS --}}
                <div class="ppat-detail-field">

                    <label>Data Berkas</label>

                    <div class="ppat-detail-input">

                        {{ $suratMasuk->data_berkas ?? '-' }}

                    </div>

                </div>


                {{-- DIPEROLEH DARI --}}
                <div class="ppat-detail-field">

                    <label>Diperoleh Dari</label>

                    <div class="ppat-detail-input">

                        {{ $suratMasuk->diperoleh_dari ?? '-' }}

                    </div>

                </div>

            </div>


            {{-- BARIS 2 --}}
            <div class="ppat-detail-grid">

                {{-- PROSES --}}
                <div class="ppat-detail-field">

                    <label>Proses</label>

                    <div class="ppat-detail-input">

                        {{ $suratMasuk->proses ?? '-' }}

                    </div>

                </div>


                {{-- DANA MASUK --}}
                <div class="ppat-detail-field">

                    <label>Dana Masuk</label>

                    <div class="ppat-detail-input">

                        @if($suratMasuk->dana_masuk !== null)

                            Rp {{ number_format($suratMasuk->dana_masuk, 0, ',', '.') }}

                        @else

                            -

                        @endif

                    </div>

                </div>


                {{-- DANA KELUAR --}}
                <div class="ppat-detail-field">

                    <label>Dana Keluar</label>

                    <div class="ppat-detail-input">

                        @if($suratMasuk->dana_keluar !== null)

                            Rp {{ number_format($suratMasuk->dana_keluar, 0, ',', '.') }}

                        @else

                            -

                        @endif

                    </div>

                </div>


                {{-- KETERANGAN --}}
                <div class="ppat-detail-field">

                    <label>Keterangan</label>

                    <div class="ppat-detail-input">

                        {{ $suratMasuk->keterangan ?? '-' }}

                    </div>

                </div>

            </div>


            {{-- =================================================
                 BUTTON KEMBALI
                 ================================================= --}}
            <div class="ppat-detail-footer">

                <a
                    href="{{ route('ppat.suratmasuk.index') }}"
                    class="ppat-btn-kembali"
                >
                    Kembali
                </a>

            </div>


        </div>

    </main>

</div>

@endsection
