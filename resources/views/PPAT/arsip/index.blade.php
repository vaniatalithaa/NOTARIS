@extends('layouts.app')

<link rel="stylesheet" href="{{ asset('css/ppat-arsip.css') }}">

@section('content')

<div class="ppat-arsip-wrapper">

    {{-- =====================================================
         SIDEBAR PPAT
         ===================================================== --}}

    <aside class="ppat-arsip-sidebar">

        {{-- LOGO DAN IDENTITAS KANTOR --}}
        <div class="ppat-arsip-sidebar-header">

            <div class="ppat-arsip-logo-box">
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


        {{-- =================================================
             MENU SIDEBAR
             ================================================= --}}

        <nav class="ppat-arsip-menu">

            {{-- DASHBOARD --}}
            <a href="{{ route('dashboard.ppat') }}">

                <i class="fa-solid fa-house"></i>

                <span>
                    Dashboard
                </span>

            </a>


            {{-- SURAT MASUK --}}
            <a href="{{ route('ppat.suratmasuk.index') }}">

                <i class="fa-solid fa-inbox"></i>

                <span>
                    Surat Masuk
                </span>

            </a>


            {{-- SURAT KELUAR --}}
            <a href="{{ route('ppat.suratkeluar.index') }}">

                <i class="fa-solid fa-file-export"></i>

                <span>
                    Surat Keluar
                </span>

            </a>


            {{-- DATA KLIEN --}}
            <a href="{{ route('ppat.klien.index') }}">

                <i class="fa-solid fa-users"></i>

                <span>
                    Data Klien
                </span>

            </a>


            {{-- ARSIP DOKUMEN --}}
            <a
                href="{{ route('ppat.arsip.index') }}"
                class="active"
            >

                <i class="fa-solid fa-box-archive"></i>

                <span>
                    Arsip Dokumen
                </span>

            </a>

            
            <!-- LAPORAN -->
        <li>
            <a href="{{ route('ppat.laporan.index') }}">
                <i class="fa-solid fa-file-lines"></i>
                <span>Laporan</span>
            </a>
        </li>

        </nav>

    </aside>


    {{-- =====================================================
         CONTENT
         ===================================================== --}}

    <main class="ppat-arsip-content">


        {{-- =================================================
             HEADER
             ================================================= --}}

        <div class="ppat-arsip-header">

            <h1>
                Arsip Dokumen
            </h1>

        </div>


        {{-- =================================================
             TOOLBAR
             ================================================= --}}

        <div class="ppat-arsip-toolbar">


            {{-- SEARCH --}}
            <div class="ppat-arsip-search">

                <input
                    type="text"
                    placeholder="Cari dokumen..."
                    id="searchArsip"
                >

            </div>


            {{-- BUTTON SEARCH --}}
            <button
                type="button"
                class="ppat-arsip-search-button"
            >

                <i class="fa-solid fa-magnifying-glass"></i>

            </button>


            {{-- FILTER --}}
            <select
                class="ppat-arsip-filter"
                id="filterArsip"
            >

                <option value="">
                    Filter
                </option>

                <option value="Surat Masuk">
                    Surat Masuk
                </option>

                <option value="Surat Keluar">
                    Surat Keluar
                </option>

            </select>


            {{-- TAMBAH ARSIP --}}
            <a
    href="{{ route('ppat.arsip.create') }}"
    class="ppat-arsip-btn-tambah"
>
    <i class="fa-solid fa-plus"></i>
    Tambah Arsip
</a>

        </div>


        {{-- =================================================
             CARD TABLE
             ================================================= --}}

        <div class="ppat-arsip-card">

            <div class="ppat-arsip-table-wrapper">

                <table class="ppat-arsip-table">

                    <thead>

                        <tr>

                            <th>
                                Kategori
                            </th>

                            <th>
                                Nama Dokumen
                            </th>

                            <th>
                                Tanggal
                            </th>

                            <th>
                                Ukuran
                            </th>

                            <th>
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <tbody>

    @forelse($arsips as $arsip)

        <tr>

            {{-- KATEGORI --}}
            <td>
                {{ $arsip->kategori }}
            </td>


            {{-- NAMA DOKUMEN --}}
            <td>
                {{ $arsip->nama_dokumen }}
            </td>


            {{-- TANGGAL --}}
            <td>
                {{ \Carbon\Carbon::parse($arsip->tanggal)->locale('id')->translatedFormat('d F Y') }}
            </td>


            {{-- UKURAN FILE --}}
            <td>

                @if($arsip->file && \Illuminate\Support\Facades\Storage::disk('public')->exists($arsip->file))

                    {{ number_format(
                        \Illuminate\Support\Facades\Storage::disk('public')->size($arsip->file) / 1024,
                        0
                    ) }}
                    KB

                @else

                    -

                @endif

            </td>


            {{-- AKSI --}}
            <td>

                <div class="arsip-actions">

                    {{-- DOWNLOAD / BUKA FILE --}}
                    @if($arsip->file)

                        <a
                            href="{{ asset('storage/' . $arsip->file) }}"
                            target="_blank"
                            class="action-pdf"
                            title="Buka Dokumen"
                        >
                            <i class="fa-solid fa-file-pdf"></i>
                        </a>

                    @endif


                    {{-- LIHAT --}}
                    @if($arsip->file)
    <a
        href="{{ asset('storage/' . $arsip->file) }}"
        target="_blank"
        class="action-view"
        title="Lihat Dokumen"
    >
        <i class="fa-solid fa-eye"></i>
    </a>
@endif


                    {{-- HAPUS --}}
                    <form
                        action="{{ route('ppat.arsip.destroy', $arsip->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus arsip ini?')"
                    >

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="action-delete"
                            title="Hapus"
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
                colspan="5"
                style="text-align:center; padding:30px;"
            >
                Belum ada arsip dokumen.
            </td>

        </tr>

    @endforelse

</tbody>


                </table>

            </div>

        </div>

    </main>

</div>


{{-- =====================================================
     SEARCH SEDERHANA
     ===================================================== --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    const searchInput =
        document.getElementById('searchArsip');

    const filter =
        document.getElementById('filterArsip');

    const tableBody =
        document.getElementById('ppatArsipTableBody');


    function filterTable() {

        const keyword =
            searchInput.value.toLowerCase();

        const selectedFilter =
            filter.value.toLowerCase();


        const rows =
            tableBody.querySelectorAll('tr');


        rows.forEach(function (row) {

            const text =
                row.innerText.toLowerCase();


            const kategori =
                row.cells[0].innerText.toLowerCase();


            const matchSearch =
                text.includes(keyword);


            const matchFilter =
                selectedFilter === '' ||
                kategori === selectedFilter;


            if (
                matchSearch &&
                matchFilter
            ) {

                row.style.display = '';

            } else {

                row.style.display = 'none';

            }

        });

    }


    searchInput.addEventListener(
        'input',
        filterTable
    );


    filter.addEventListener(
        'change',
        filterTable
    );

});

</script>

@endsection
