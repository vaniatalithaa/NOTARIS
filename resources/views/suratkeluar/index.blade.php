@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/suratkeluar.css') }}">

<div class="suratkeluar-page">

    <!-- SIDEBAR -->
    <aside class="suratkeluar-sidebar">

        <!-- LOGO -->
        <div class="suratkeluar-brand">

            <div class="suratkeluar-logo">
                <i class="fa-solid fa-scale-balanced"></i>
            </div>

            <h2>
                KANTOR<br>
                NOTARIS
            </h2>

            <p>
                YATUN NURYATI,<br>
                S.H., M.Kn.
            </p>

        </div>


        <!-- MENU -->
        <nav class="suratkeluar-menu">

            <!-- DASHBOARD -->
            <a href="{{ route('dashboard.notaris') }}">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>


            <!-- SURAT MASUK -->
            <a href="{{ route('suratmasuk.index') }}">
                <i class="fa-solid fa-inbox"></i>
                <span>Surat Masuk</span>
            </a>


            <!-- SURAT KELUAR -->
            <a href="{{ route('suratkeluar.index') }}" class="active">
                <i class="fa-solid fa-file-export"></i>
                <span>Surat Keluar</span>
            </a>


            <!-- DATA KLIEN -->
            <a href="{{ route('klien.index') }}">
                <i class="fa-solid fa-users"></i>
                <span>Data Klien</span>
            </a>


            <!-- ARSIP DOKUMEN -->
            <a href="{{ route('arsip') }}">
                <i class="fa-solid fa-box-archive"></i>
                <span>Arsip Dokumen</span>
            </a>


            <!-- LAPORAN -->
            <a href="{{ route('laporan') }}">
                <i class="fa-solid fa-file-lines"></i>
                <span>Laporan</span>
            </a>

        </nav>

    </aside>


    <!-- CONTENT -->
    <main class="suratkeluar-content">

        <!-- HEADER -->
<div class="suratkeluar-header">

    <div class="suratkeluar-header-title">

        <h1>Surat Keluar</h1>

        <p>
            Kelola data surat keluar kantor notaris.
        </p>

    </div>

</div>


        <!-- SEARCH -->
        <div class="suratkeluar-toolbar">

            <div class="suratkeluar-search">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    placeholder="Cari surat keluar..."
                >

            </div>

        </div>


        <!-- DATA SURAT -->
        <!-- DATA SURAT -->
<div class="suratkeluar-card">

    <div class="suratkeluar-card-header">

        <div class="suratkeluar-card-title">

            <h2>Data Surat Keluar</h2>

            <p>
                Daftar surat keluar yang tersimpan
                dalam sistem.
            </p>

        </div>

        <!-- BUTTON TAMBAH SURAT -->
        <a
            href="{{ route('suratkeluar.create') }}"
            class="btn-tambah-suratkeluar"
        >
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Surat Keluar</span>
        </a>

    </div>


            <!-- TABEL -->
            <div class="suratkeluar-table-wrapper">

                <table class="suratkeluar-table">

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

                                <td>
                                    {{ $loop->iteration }}
                                </td>


                                <td>
                                    {{ \Carbon\Carbon::parse($surat->tanggal_surat)->locale('id')->translatedFormat('d F Y') }}
                                </td>


                                <td>
                                    <strong>
                                        {{ $surat->nomor_surat }}
                                    </strong>
                                </td>


                                <td>
                                    {{ $surat->alamat_pengiriman }}
                                </td>


                                <td>
                                    {{ $surat->perihal }}
                                </td>


                                <td>
                                    {{ $surat->nama_petugas }}
                                </td>


                                <!-- STATUS -->
                                <td>

                                    @if($surat->status_pengiriman == 'Terkirim')

                                        <span class="suratkeluar-status terkirim">
                                            <span></span>
                                            Terkirim
                                        </span>

                                    @elseif($surat->status_pengiriman == 'Diproses')

                                        <span class="suratkeluar-status diproses">
                                            <span></span>
                                            Diproses
                                        </span>

                                    @elseif($surat->status_pengiriman == 'Draf')

                                        <span class="suratkeluar-status draf">
                                            <span></span>
                                            Draf
                                        </span>

                                    @else

                                        <span class="suratkeluar-status">
                                            {{ $surat->status_pengiriman }}
                                        </span>

                                    @endif

                                </td>


                                <!-- AKSI -->
                                <td>

                                    <div class="suratkeluar-actions">

                                        <!-- LIHAT -->
                                        <a
                                            href="{{ route('suratkeluar.show', $surat->id) }}"
                                            class="suratkeluar-action view"
                                            title="Lihat Surat"
                                        >
                                            <i class="fa-solid fa-eye"></i>
                                        </a>


                                        <!-- EDIT -->
                                        <a
                                            href="{{ route('suratkeluar.edit', $surat->id) }}"
                                            class="suratkeluar-action edit"
                                            title="Edit Surat"
                                        >
                                            <i class="fa-solid fa-pen"></i>
                                        </a>


                                        <!-- HAPUS -->
                                        <form
                                            action="{{ route('suratkeluar.destroy', $surat->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus surat ini?');"
                                        >

                                            @csrf

                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="suratkeluar-action delete"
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
                                    class="suratkeluar-empty"
                                >

                                    <i class="fa-solid fa-envelope-open-text"></i>

                                    <h3>
                                        Belum ada data surat keluar
                                    </h3>

                                    <p>
                                        Data surat keluar akan tampil di sini.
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
