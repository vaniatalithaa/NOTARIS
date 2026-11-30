@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/ppatsuratkeluar.css') }}">

<div class="ppat-suratkeluar-page">

    <!-- =====================================================
         SIDEBAR PPAT
    ====================================================== -->
    <aside class="ppat-suratkeluar-sidebar">

        <!-- LOGO & BRAND -->
        <div class="ppat-suratkeluar-brand">

            <div class="ppat-suratkeluar-logo">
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


        <!-- =================================================
             MENU PPAT
        ================================================== -->
        <nav class="ppat-suratkeluar-menu">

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
            <a
                href="{{ route('ppat.suratkeluar.index') }}"
                class="active"
            >
                <i class="fa-solid fa-file-export"></i>
                <span>Surat Keluar</span>
            </a>


            <!-- DATA KLIEN -->
            <a href="{{ route('ppat.klien.index') }}">
                <i class="fa-solid fa-users"></i>
                <span>Data Klien</span>
            </a>


            <!-- ARSIP -->
            <a href="{{ route('ppat.arsip.index') }}">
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
    ====================================================== -->
    <main class="ppat-suratkeluar-content">


        <!-- =================================================
             HEADER
        ================================================== -->
        <div class="ppat-suratkeluar-header">

            <div class="ppat-suratkeluar-header-title">

                <h1>Surat Keluar</h1>

                <p>
                    Kelola data surat keluar kantor PPAT.
                </p>

            </div>

        </div>


        <!-- =================================================
             SEARCH
        ================================================== -->
        <div class="ppat-suratkeluar-toolbar">

            <form
                action="{{ route('ppat.suratkeluar.index') }}"
                method="GET"
                class="ppat-suratkeluar-search"
            >

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari surat keluar..."
                >

            </form>

        </div>


        <!-- =================================================
             DATA SURAT KELUAR
        ================================================== -->
        <div class="ppat-suratkeluar-card">


            <!-- CARD HEADER -->
            <div class="ppat-suratkeluar-card-header">

                <div>

                    <h2>
                        Data Surat Keluar
                    </h2>

                    <p>
                        Daftar surat keluar yang tersimpan
                        dalam sistem PPAT.
                    </p>

                </div>


                <!-- BUTTON TAMBAH -->
                <a
                    href="{{ route('ppat.suratkeluar.create') }}"
                    class="ppat-btn-tambah"
                >

                    <i class="fa-solid fa-plus"></i>

                    <span>
                        Tambah Surat Keluar
                    </span>

                </a>

            </div>


            <!-- =================================================
                 TABLE
            ================================================== -->
            <div class="ppat-suratkeluar-table-wrapper">

                <table class="ppat-suratkeluar-table">

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>Tanggal</th>

                            <th>Nomor Surat</th>

                            <th>Alamat Pengiriman</th>

                            <th>Perihal</th>

                            <th>Nama Petugas</th>

                            <th>Status</th>

                            <th>Aksi</th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($suratKeluar as $surat)

                            <tr>

                                <!-- NO -->
                                <td>
                                    {{ $loop->iteration }}
                                </td>


                                <!-- TANGGAL -->
                                <td>
                                    {{ \Carbon\Carbon::parse($surat->tanggal_surat)->locale('id')->translatedFormat('d F Y') }}
                                </td>


                                <!-- NOMOR SURAT -->
                                <td>

                                    <strong>
                                        {{ $surat->nomor_surat }}
                                    </strong>

                                </td>


                                <!-- ALAMAT -->
                                <td>
                                    {{ $surat->alamat_pengiriman }}
                                </td>


                                <!-- PERIHAL -->
                                <td>
                                    {{ $surat->perihal }}
                                </td>


                                <!-- PETUGAS -->
                                <td>
                                    {{ $surat->nama_petugas }}
                                </td>


                                <!-- STATUS -->
                                <td>

                                    @if($surat->status_pengiriman == 'Terkirim')

                                        <span class="ppat-status terkirim">

                                            <span></span>

                                            Terkirim

                                        </span>

                                    @elseif($surat->status_pengiriman == 'Diproses')

                                        <span class="ppat-status diproses">

                                            <span></span>

                                            Diproses

                                        </span>

                                    @elseif($surat->status_pengiriman == 'Draf')

                                        <span class="ppat-status draf">

                                            <span></span>

                                            Draf

                                        </span>

                                    @else

                                        <span class="ppat-status">

                                            {{ $surat->status_pengiriman }}

                                        </span>

                                    @endif

                                </td>


                                <!-- AKSI -->
                                <td>

                                    <div class="ppat-suratkeluar-actions">


                                        <!-- LIHAT -->
                                        <a
                                            href="{{ route('ppat.suratkeluar.show', $surat->id) }}"
                                            class="ppat-action view"
                                            title="Lihat Surat"
                                        >

                                            <i class="fa-solid fa-eye"></i>

                                        </a>


                                        <!-- EDIT -->
                                        <a
                                            href="{{ route('ppat.suratkeluar.edit', $surat->id) }}"
                                            class="ppat-action edit"
                                            title="Edit Surat"
                                        >

                                            <i class="fa-solid fa-pen"></i>

                                        </a>


                                        <!-- HAPUS -->
                                        <form
                                            action="{{ route('ppat.suratkeluar.destroy', $surat->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus surat ini?');"
                                        >

                                            @csrf

                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="ppat-action delete"
                                                title="Hapus Surat"
                                            >

                                                <i class="fa-solid fa-trash"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>


                        @empty

                            <tr>

                                <td
                                    colspan="8"
                                    class="ppat-empty"
                                >

                                    <i class="fa-solid fa-envelope-open-text"></i>

                                    <h3>
                                        Belum ada data surat keluar
                                    </h3>

                                    <p>
                                        Data surat keluar PPAT akan tampil di sini.
                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</div>

@endsection
