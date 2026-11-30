@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/ppatsuratmasuk.css') }}">

<div class="ppat-suratmasuk">

    <!-- SIDEBAR -->
    <aside class="ppat-suratmasuk-sidebar">

        <!-- LOGO -->
        <div class="ppat-suratmasuk-brand">

            <div class="ppat-suratmasuk-logo">
                <i class="fa-solid fa-scale-balanced"></i>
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


        <!-- MENU -->
        <nav class="ppat-suratmasuk-menu">

            <!-- DASHBOARD -->
            <a href="{{ route('dashboard.ppat') }}">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>


            <!-- SURAT MASUK -->
            <a
                href="{{ route('ppat.suratmasuk.index') }}"
                class="active"
            >
                <i class="fa-solid fa-inbox"></i>
                <span>Surat Masuk</span>
            </a>


            <!-- SURAT KELUAR -->
            <a href="{{ route('ppat.suratkeluar.index') }}">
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


    <!-- CONTENT -->
    <main class="ppat-suratmasuk-content">

        <!-- HEADER -->
        <div class="ppat-suratmasuk-header">

            <div>

                <h1>Surat Masuk</h1>

                <p>
                    Kelola data surat masuk kantor PPAT.
                </p>

            </div>

        </div>


        <!-- TOOLBAR -->
        <div class="ppat-suratmasuk-toolbar">

            <!-- SEARCH -->
            <div class="ppat-suratmasuk-search">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    id="searchSuratMasuk"
                    placeholder="Cari surat masuk..."
                >

            </div>


            <!-- TAMBAH -->
            <a
                href="{{ route('ppat.suratmasuk.create') }}"
                class="btn-tambah-ppat-suratmasuk"
            >
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Surat Masuk</span>
            </a>

        </div>


        <!-- CARD -->
        <div class="ppat-suratmasuk-card">

            <!-- CARD HEADER -->
            <div class="ppat-suratmasuk-card-header">

                <div>

                    <h2>Data Surat Masuk PPAT</h2>

                    <p>
                        Daftar surat masuk yang tersimpan dalam sistem.
                    </p>

                </div>

            </div>


            <!-- TABLE -->
            <div class="ppat-suratmasuk-table-wrapper">

                <table class="ppat-suratmasuk-table">

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>Tanggal</th>

                            <th>Nama Pemohon</th>

                            <th>Data Berkas</th>

                            <th>Diperoleh Dari</th>

                            <th>Proses</th>

                            <th>Dana Masuk</th>

                            <th>Dana Keluar</th>

                            <th>Keterangan</th>

                            <th>Aksi</th>

                        </tr>

                    </thead>


                    <tbody id="tabelSuratMasuk">

                        @forelse($suratMasuks as $surat)

                            <tr>

                                <!-- NO -->
                                <td>
                                    {{ $loop->iteration }}
                                </td>


                                <!-- TANGGAL -->
                                <td>
                                    {{ \Carbon\Carbon::parse($surat->tanggal_berkas)->locale('id')->translatedFormat('d F Y') }}
                                </td>


                                <!-- NAMA PEMOHON -->
                                <td>
                                    <strong>
                                        {{ $surat->nama_pemohon }}
                                    </strong>
                                </td>


                                <!-- DATA BERKAS -->
                                <td>
                                    {{ $surat->data_berkas }}
                                </td>


                                <!-- DIPEROLEH DARI -->
                                <td>
                                    {{ $surat->diperoleh_dari }}
                                </td>


                                <!-- PROSES -->
                                <td>
                                    {{ $surat->proses }}
                                </td>


                                <!-- DANA MASUK -->
                                <td>
                                    Rp
                                    {{ number_format($surat->dana_masuk ?? 0, 0, ',', '.') }}
                                </td>


                                <!-- DANA KELUAR -->
                                <td>
                                    Rp
                                    {{ number_format($surat->dana_keluar ?? 0, 0, ',', '.') }}
                                </td>


                                <!-- KETERANGAN -->
                                <td>
                                    {{ $surat->keterangan ?? '-' }}
                                </td>

<!-- AKSI -->
<td class="ppat-action">

    <div class="ppat-action-buttons">

        <!-- LIHAT -->
        <a
            href="{{ route('ppat.suratmasuk.show', $surat->id) }}"
            class="ppat-action-btn ppat-view"
            title="Lihat"
        >
            <i class="fa-solid fa-eye"></i>
        </a>

        <!-- EDIT -->
        <a
            href="{{ route('ppat.suratmasuk.edit', $surat->id) }}"
            class="ppat-action-btn ppat-edit"
            title="Edit"
        >
            <i class="fa-solid fa-pen"></i>
        </a>

        <!-- HAPUS -->
        <form
            action="{{ route('ppat.suratmasuk.destroy', $surat->id) }}"
            method="POST"
            onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');"
        >
            @csrf
            @method('DELETE')

            <button
                type="submit"
                class="ppat-action-btn ppat-delete"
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
                                    colspan="10"
                                    class="ppat-suratmasuk-empty"
                                >

                                    <i class="fa-solid fa-envelope-open-text"></i>

                                    <h3>
                                        Belum ada data surat masuk
                                    </h3>

                                    <p>
                                        Data surat masuk PPAT akan tampil di sini.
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


<!-- SEARCH JAVASCRIPT -->
<script>

document.addEventListener("DOMContentLoaded", function () {

    const searchInput =
        document.getElementById("searchSuratMasuk");

    const tableRows =
        document.querySelectorAll("#tabelSuratMasuk tr");


    if (searchInput) {

        searchInput.addEventListener("keyup", function () {

            const keyword =
                this.value.toLowerCase();

            tableRows.forEach(function (row) {

                const text =
                    row.innerText.toLowerCase();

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
