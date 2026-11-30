@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/ppat-klien.css') }}">

<div class="ppat-klien-wrapper">

    {{-- SIDEBAR --}}
    <aside class="ppat-klien-sidebar">

        <div class="ppat-klien-sidebar-header">

            {{-- LOGO --}}
            <div class="ppat-klien-logo-box">
                <img src="{{ asset('images/logo.png') }}" alt="Logo">
            </div>

            {{-- NAMA KANTOR --}}
            <h2>
                KANTOR<br>
                NOTARIS
            </h2>

            {{-- NAMA NOTARIS --}}
            <p>
                YATUN NURYATI,<br>
                S.H., M.Kn.
            </p>

        </div>


        {{-- MENU SIDEBAR --}}
        <nav class="ppat-klien-menu">

            <a href="{{ route('dashboard.notaris') }}">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('suratmasuk.index') }}">
                <i class="fa-solid fa-inbox"></i>
                <span>Surat Masuk</span>
            </a>

            <a href="{{ route('suratkeluar.index') }}">
                <i class="fa-solid fa-file-export"></i>
                <span>Surat Keluar</span>
            </a>

            {{-- DATA KLIEN AKTIF --}}
            <a href="{{ route('klien.index') }}" class="active">
                <i class="fa-solid fa-users"></i>
                <span>Data Klien</span>
            </a>

            <a href="{{ route('arsip') }}">
                <i class="fa-solid fa-box-archive"></i>
                <span>Arsip Dokumen</span>
            </a>

            <a href="{{ route('laporan') }}">
                <i class="fa-solid fa-file-lines"></i>
                <span>Laporan</span>
            </a>

        </nav>

    </aside>


    {{-- CONTENT --}}
    <main class="ppat-klien-content">

        {{-- HEADER --}}
        <div class="ppat-klien-page-header">

            <h1>Data Klien</h1>

            <p>
                Kelola data klien kantor notaris.
            </p>

        </div>


        {{-- SEARCH --}}
        <div class="ppat-klien-search">

            <i class="fa-solid fa-magnifying-glass"></i>

            <input
                type="text"
                id="searchKlien"
                placeholder="Cari klien..."
            >

        </div>


        {{-- DAFTAR KLIEN --}}
        <div class="ppat-klien-main-card">

            <div class="ppat-klien-card-header">

                <div>
                    <h2>Daftar Klien</h2>

                    <p>
                        Data klien yang tersimpan dalam sistem.
                    </p>
                </div>


                {{-- BUTTON TAMBAH KLIEN --}}
                <a
                    href="{{ route('klien.create') }}"
                    class="ppat-klien-btn-tambah"
                >
                    <i class="fa-solid fa-plus"></i>
                    Tambah Klien
                </a>

            </div>


            {{-- TABEL KLIEN --}}
            <div class="ppat-klien-table-wrapper">

                <table class="ppat-klien-table">

                    <thead>

                        <tr>

                            <th>No</th>

                            {{-- TAMBAHAN TANGGAL --}}
                            <th>Tanggal</th>

                            <th>Nama Klien</th>

                            <th>No. Identitas</th>

                            <th>Telepon</th>

                            <th>Jenis Layanan</th>

                        </tr>

                    </thead>


                    <tbody id="tabelKlien">

                        @forelse($kliens as $index => $item)

                            <tr
                                onclick="window.location='{{ route('klien.show', $item->id) }}'"
                                style="cursor: pointer;"
                            >

                                {{-- NO --}}
                                <td>
                                    {{ $index + 1 }}
                                </td>


                                {{-- TANGGAL --}}
                                <td>
                                    @if($item->created_at)
                                        {{ \Carbon\Carbon::parse($item->created_at)->locale('id')->translatedFormat('d F Y') }}
                                    @else
                                        -
                                    @endif
                                </td>


                                {{-- NAMA KLIEN --}}
                                <td>
                                    {{ $item->nama ?? '-' }}
                                </td>


                                {{-- NO IDENTITAS --}}
                                <td>
                                    {{ $item->nik ?? '-' }}
                                </td>


                                {{-- TELEPON --}}
                                <td>
                                    {{ $item->telepon ?? '-' }}
                                </td>


                                {{-- JENIS LAYANAN --}}
                                <td>
                                    {{ $item->jenis_layanan ?? '-' }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="6"
                                    style="text-align: center;"
                                >
                                    Belum ada data klien.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</div>


{{-- JAVASCRIPT --}}
<script>

document.addEventListener("DOMContentLoaded", function () {

    /*
    |--------------------------------------------------------------------------
    | SEARCH KLIEN
    |--------------------------------------------------------------------------
    */

    const searchInput = document.getElementById("searchKlien");

    if (searchInput) {

        searchInput.addEventListener("keyup", function () {

            const keyword = this.value.toLowerCase();

            const rows = document.querySelectorAll(
                "#tabelKlien tr"
            );

            rows.forEach(function (row) {

                const text = row.innerText.toLowerCase();

                if (text.includes(keyword)) {

                    row.style.display = "";

                } else {

                    row.style.display = "none";

                }

            });

        });

    }

});

</script>

@endsection
