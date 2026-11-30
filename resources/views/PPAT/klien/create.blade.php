@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/ppat-klien-create.css') }}">

<div class="ppat-klien-create-wrapper">

    {{-- =====================================================
         SIDEBAR PPAT
    ====================================================== --}}
    <aside class="ppat-klien-create-sidebar">

        {{-- LOGO --}}
        <div class="ppat-klien-create-sidebar-header">

            <div class="ppat-klien-create-logo-box">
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


        {{-- MENU --}}
        <nav class="ppat-klien-create-menu">

            <a href="{{ route('dashboard.ppat') }}">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('ppat.suratmasuk.index') }}">
                <i class="fas fa-inbox"></i>
                <span>Surat Masuk</span>
            </a>

            <a href="{{ route('ppat.suratkeluar.index') }}">
                <i class="fas fa-paper-plane"></i>
                <span>Surat Keluar</span>
            </a>

            <a
                href="{{ route('ppat.klien.index') }}"
                class="active"
            >
                <i class="fas fa-users"></i>
                <span>Data Klien</span>
            </a>

            <a href="{{ route('ppat.arsip.index') }}">
                <i class="fas fa-archive"></i>
                <span>Arsip Dokumen</span>
            </a>

            <a href="{{ route('ppat.laporan.index') }}">
                <i class="fas fa-file-alt"></i>
                <span>Laporan</span>
            </a>

        </nav>

    </aside>


    {{-- =====================================================
         CONTENT
    ====================================================== --}}
    <main class="ppat-klien-create-content">

        {{-- JUDUL --}}
        <div class="ppat-klien-create-header">

            <h1>Tambah Klien</h1>

        </div>


        {{-- CARD FORM --}}
        <div class="ppat-klien-create-card">

            <form
                action="{{ route('ppat.klien.store') }}"
                method="POST"
            >

                @csrf


                {{-- FORM GRID --}}
                <div class="ppat-klien-create-grid">


                    {{-- NAMA KLIEN --}}
                    <div class="ppat-klien-create-group">

                        <label for="nama">
                            Nama Klien
                        </label>

                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            value="{{ old('nama') }}"
                            placeholder="Masukkan nama klien"
                            required
                        >

                        @error('nama')
                            <small class="ppat-klien-create-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                    {{-- NIK --}}
                    <div class="ppat-klien-create-group">

                        <label for="nik">
                            No. Identitas / NIK
                        </label>

                        <input
                            type="text"
                            id="nik"
                            name="nik"
                            value="{{ old('nik') }}"
                            placeholder="Masukkan NIK / nomor identitas"
                            required
                        >

                        @error('nik')
                            <small class="ppat-klien-create-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                    {{-- TELEPON --}}
                    <div class="ppat-klien-create-group">

                        <label for="telepon">
                            Telepon
                        </label>

                        <input
                            type="text"
                            id="telepon"
                            name="telepon"
                            value="{{ old('telepon') }}"
                            placeholder="Masukkan nomor telepon"
                            required
                        >

                        @error('telepon')
                            <small class="ppat-klien-create-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                    {{-- EMAIL --}}
                    <div class="ppat-klien-create-group">

                        <label for="email">
                            Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email"
                        >

                    </div>


                    {{-- JENIS LAYANAN --}}
                    <div class="ppat-klien-create-group">

                        <label for="jenis_layanan">
                            Jenis Layanan
                        </label>

                        <input
                            type="text"
                            id="jenis_layanan"
                            name="jenis_layanan"
                            value="{{ old('jenis_layanan') }}"
                            placeholder="Masukkan jenis layanan"
                            required
                        >

                        @error('jenis_layanan')
                            <small class="ppat-klien-create-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                    {{-- ALAMAT --}}
                    <div class="ppat-klien-create-group ppat-klien-create-full">

                        <label for="alamat">
                            Alamat
                        </label>

                        <textarea
                            id="alamat"
                            name="alamat"
                            placeholder="Masukkan alamat klien"
                        >{{ old('alamat') }}</textarea>

                    </div>

                </div>


                {{-- =================================================
                     BUTTON
                ================================================== --}}
                <div class="ppat-klien-create-actions">

                    <a
                        href="{{ route('ppat.klien.index') }}"
                        class="ppat-klien-btn-cancel"
                    >
                        Kembali
                    </a>

                    <button
                        type="submit"
                        class="ppat-klien-btn-save"
                    >
                        <i class="fas fa-save"></i>
                        Simpan Klien
                    </button>

                </div>

            </form>

        </div>

    </main>

</div>

@endsection