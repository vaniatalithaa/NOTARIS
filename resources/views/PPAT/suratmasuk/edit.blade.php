@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/ppatsuratmasuk.css') }}">

<div class="ppat-edit-page">

    {{-- =====================================================
         SIDEBAR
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

            <a href="{{ route('ppat.suratmasuk.index') }}"
               class="active">
                <i class="fa-solid fa-inbox"></i>
                <span>Surat Masuk</span>
            </a>

            <a href="#">
                <i class="fa-solid fa-paper-plane"></i>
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

            <h1>Edit Surat Masuk</h1>

        </div>


        {{-- =====================================================
             FORM CARD
             ===================================================== --}}
        <div class="ppat-edit-card">

            <form
                action="{{ route('ppat.suratmasuk.update', $suratMasuk->id) }}"
                method="POST"
            >

                @csrf
                @method('PUT')


                {{-- =================================================
                     BARIS 1
                     ================================================= --}}
                <div class="ppat-edit-grid">


                    {{-- TANGGAL BERKAS --}}
                    <div class="ppat-edit-field">

                        <label for="tanggal_berkas">
                            Tanggal Berkas
                        </label>

                        <input
                            type="date"
                            id="tanggal_berkas"
                            name="tanggal_berkas"
                            value="{{ old('tanggal_berkas', $suratMasuk->tanggal_berkas) }}"
                            required
                        >

                    </div>


                    {{-- NAMA PEMOHON --}}
                    <div class="ppat-edit-field">

                        <label for="nama_pemohon">
                            Nama Pemohon
                        </label>

                        <input
                            type="text"
                            id="nama_pemohon"
                            name="nama_pemohon"
                            value="{{ old('nama_pemohon', $suratMasuk->nama_pemohon) }}"
                            required
                        >

                    </div>


                    {{-- DATA BERKAS --}}
                    <div class="ppat-edit-field">

                        <label for="data_berkas">
                            Data Berkas
                        </label>

                        <input
                            type="text"
                            id="data_berkas"
                            name="data_berkas"
                            value="{{ old('data_berkas', $suratMasuk->data_berkas) }}"
                            required
                        >

                    </div>


                    {{-- DIPEROLEH DARI --}}
                    <div class="ppat-edit-field">

                        <label for="diperoleh_dari">
                            Diperoleh Dari
                        </label>

                        <input
                            type="text"
                            id="diperoleh_dari"
                            name="diperoleh_dari"
                            value="{{ old('diperoleh_dari', $suratMasuk->diperoleh_dari) }}"
                            required
                        >

                    </div>

                </div>


                {{-- =================================================
                     BARIS 2
                     ================================================= --}}
                <div class="ppat-edit-grid">


                    {{-- PROSES --}}
                    <div class="ppat-edit-field">

                        <label for="proses">
                            Proses
                        </label>

                        <input
                            type="text"
                            id="proses"
                            name="proses"
                            value="{{ old('proses', $suratMasuk->proses) }}"
                            required
                        >

                    </div>


                    {{-- DANA MASUK --}}
                    <div class="ppat-edit-field">

                        <label for="dana_masuk">
                            Dana Masuk
                        </label>

                        <input
                            type="number"
                            id="dana_masuk"
                            name="dana_masuk"
                            value="{{ old('dana_masuk', $suratMasuk->dana_masuk) }}"
                            min="0"
                        >

                    </div>


                    {{-- DANA KELUAR --}}
                    <div class="ppat-edit-field">

                        <label for="dana_keluar">
                            Dana Keluar
                        </label>

                        <input
                            type="number"
                            id="dana_keluar"
                            name="dana_keluar"
                            value="{{ old('dana_keluar', $suratMasuk->dana_keluar) }}"
                            min="0"
                        >

                    </div>


                    {{-- KETERANGAN --}}
                    <div class="ppat-edit-field">

                        <label for="keterangan">
                            Keterangan
                        </label>

                        <input
                            type="text"
                            id="keterangan"
                            name="keterangan"
                            value="{{ old('keterangan', $suratMasuk->keterangan) }}"
                        >

                    </div>

                </div>


                {{-- =================================================
                     BUTTON
                     ================================================= --}}
                <div class="ppat-edit-actions">

                    <a
                        href="{{ route('ppat.suratmasuk.index') }}"
                        class="ppat-btn-batal"
                    >
                        Kembali
                    </a>

                    <button
                        type="submit"
                        class="ppat-btn-simpan"
                    >
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </main>

</div>

@endsection