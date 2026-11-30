@extends('layouts.app')

<link rel="stylesheet" href="{{ asset('css/ppat-klien.css') }}">

@section('content')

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
                PPAT
            </h2>

            {{-- NAMA PPAT --}}
            <p>
                YATUN NURYATI,<br>
                S.H., M.Kn.
            </p>

        </div>


        {{-- MENU --}}
        <nav class="ppat-klien-menu">

            <a href="{{ route('dashboard.ppat') }}">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('ppat.suratmasuk.index') }}">
                <i class="fa-solid fa-inbox"></i>
                <span>Surat Masuk</span>
            </a>

            <a href="{{ route('ppat.suratkeluar.index') }}">
                <i class="fa-solid fa-file-export"></i>
                <span>Surat Keluar</span>
            </a>

            <a href="{{ route('ppat.klien.index') }}" class="active">
                <i class="fa-solid fa-users"></i>
                <span>Data Klien</span>
            </a>

            <a href="{{ route('ppat.arsip.index') }}">
                <i class="fa-solid fa-box-archive"></i>
                <span>Arsip Dokumen</span>
            </a>

            <!-- LAPORAN -->
            <li class="active">
                <a class="menu-link" href="{{ route('ppat.laporan.index') }}">
                    <i class="fa-solid fa-file"></i>
                    <span>Laporan</span>
                </a>
            </li>

        </nav>

    </aside>


    {{-- CONTENT --}}
    <main class="ppat-klien-content">

        {{-- HEADER --}}
        <div class="ppat-klien-page-header">

            <h1>Data Klien</h1>

            <p>
                Kelola data klien kantor PPAT.
            </p>

        </div>


        {{-- SEARCH --}}
        <div class="ppat-klien-search">

            <i class="fa-solid fa-magnifying-glass"></i>

            <input
                type="text"
                id="searchPpatKlien"
                placeholder="Cari klien..."
            >

        </div>


        {{-- CARD --}}
        <div class="ppat-klien-main-card">

            {{-- HEADER CARD --}}
            <div class="ppat-klien-card-header">

                <div>
                    <h2>Daftar Klien PPAT</h2>

                    <p>
                        Data klien yang tersimpan dalam sistem PPAT.
                    </p>
                </div>

                {{-- TAMBAH --}}
                <a
                    href="{{ route('ppat.klien.create') }}"
                    class="ppat-klien-btn-tambah"
                >
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah Klien</span>
                </a>

            </div>


            {{-- TABLE --}}
            <div class="ppat-klien-table-wrapper">

                <table class="ppat-klien-table">

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Klien</th>
                            <th>No. Identitas</th>
                            <th>Telepon</th>
                            <th>Jenis Layanan</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody id="tabelPpatKlien">

                        @forelse($kliens as $index => $item)

                            <tr>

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

                                {{-- NAMA --}}
                                <td>
                                    {{ $item->nama ?? '-' }}
                                </td>

                                {{-- NIK --}}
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

                                {{-- AKSI --}}
                                <td>

                                    <div class="ppat-klien-actions">

                                        {{-- DETAIL --}}
                                        <a
                                            href="{{ route('ppat.klien.show', $item->id) }}"
                                            class="ppat-klien-action-view"
                                            title="Lihat"
                                        >
                                            <i class="fa-solid fa-eye"></i>
                                        </a>

                                        {{-- EDIT --}}
                                        <a
                                            href="{{ route('ppat.klien.edit', $item->id) }}"
                                            class="ppat-klien-action-edit"
                                            title="Edit"
                                        >
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        {{-- HAPUS --}}
                                        <form
                                            action="{{ route('ppat.klien.destroy', $item->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data klien ini?')"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="ppat-klien-action-delete"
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

                                <td colspan="7" class="ppat-klien-empty">
                                    Belum ada data klien PPAT.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</div>


{{-- SEARCH --}}
<script>

document.addEventListener("DOMContentLoaded", function () {

    const searchInput =
        document.getElementById("searchPpatKlien");

    if (!searchInput) {
        return;
    }

    searchInput.addEventListener("keyup", function () {

        const keyword =
            this.value.toLowerCase();

        const rows =
            document.querySelectorAll(
                "#tabelPpatKlien tr"
            );

        rows.forEach(function (row) {

            const text =
                row.innerText.toLowerCase();

            if (text.includes(keyword)) {

                row.style.display = "";

            } else {

                row.style.display = "none";

            }

        });

    });

});

</script>

@endsection
