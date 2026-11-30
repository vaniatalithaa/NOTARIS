@extends('layouts.app')

@section('content')

<!-- CSS KHUSUS SURAT MASUK -->
<link rel="stylesheet" href="{{ asset('css/suratmasuk.css') }}?v={{ time() }}">

<div class="surat-masuk-page">

    {{-- =====================================================
         SIDEBAR
         ===================================================== --}}
    <aside class="sm-sidebar">

        {{-- LOGO --}}
        <div class="sm-logo">

            <div class="sm-logo-box">
                <i class="fa-solid fa-scale-balanced"></i>
            </div>

            <h3>
                KANTOR<br>
                NOTARIS
            </h3>

            <small>
                YATUN NURYATI,<br>
                S.H., M.Kn.
            </small>

        </div>


        {{-- MENU --}}
        <ul class="sm-menu">

            <li>
                <a href="{{ route('dashboard.notaris') }}">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>
            </li>


            <li class="active">
                <a href="{{ route('suratmasuk.index') }}">
                    <i class="fa-solid fa-inbox"></i>
                    <span>Surat Masuk</span>
                </a>
            </li>


            <li>
                <a href="{{ route('suratkeluar.index') }}">
                    <i class="fa-solid fa-file-export"></i>
                    <span>Surat Keluar</span>
                </a>
            </li>


            <li>
                <a href="{{ route('klien.index') }}">
                    <i class="fa-solid fa-users"></i>
                    <span>Data Klien</span>
                </a>
            </li>

            <li>
                <a href="{{ route('arsip') }}">
                    <i class="fa-solid fa-box-archive"></i>
                    <span>Arsip Dokumen</span>
                </a>
            </li>


            <li>
                <a href="{{ route('laporan') }}">
                    <i class="fa-solid fa-file-lines"></i>
                    <span>Laporan</span>
                </a>
            </li>

        </ul>

    </aside>


    {{-- =====================================================
         CONTENT
         ===================================================== --}}
    <main class="sm-content">


        {{-- JUDUL --}}
        <h1 class="sm-title">
            Surat Masuk
        </h1>


        {{-- BUTTON TAMBAH --}}
        <div class="sm-top-button">

            <a
                href="{{ route('suratmasuk.create') }}"
                class="sm-add-btn"
            >
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Surat</span>
            </a>

        </div>


        {{-- =================================================
             TABLE
             ================================================= --}}
        <div class="sm-table-box">

            <table class="sm-table">

                <thead>

                    <tr>

                        <th>No</th>
                        <th>Tanggal Berkas</th>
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


                <tbody>

                    @forelse ($suratMasuks as $item)

                        <tr>

                            {{-- NO --}}
                            <td>
                                {{ $loop->iteration }}
                            </td>


                            {{-- TANGGAL BERKAS --}}
                            <td>

                                @if($item->tanggal_berkas)
                                    {{ \Carbon\Carbon::parse($item->tanggal_berkas)->locale('id')->translatedFormat('d F Y') }}
                                @elseif($item->tanggal)
                                    {{ \Carbon\Carbon::parse($item->tanggal)->locale('id')->translatedFormat('d F Y') }}
                                @else
                                    -
                                @endif

                            </td>


                            {{-- NAMA PEMOHON --}}
                            <td>
                                {{ $item->nama_pemohon ?? '-' }}
                            </td>


                            {{-- DATA BERKAS --}}
                            <td>
                                {{ $item->data_berkas ?? '-' }}
                            </td>


                            {{-- DIPEROLEH DARI --}}
                            <td>
                                {{ $item->diperoleh_dari ?? '-' }}
                            </td>


                            {{-- PROSES --}}
                            <td>
                                {{ $item->proses ?? '-' }}
                            </td>


                            {{-- DANA MASUK --}}
                            <td>

                                @if(
                                    $item->dana_masuk !== null &&
                                    $item->dana_masuk !== ''
                                )

                                    Rp {{ number_format((float) $item->dana_masuk, 0, ',', '.') }}

                                @else

                                    -

                                @endif

                            </td>


                            {{-- DANA KELUAR --}}
                            <td>

                                @if(
                                    $item->dana_keluar !== null &&
                                    $item->dana_keluar !== ''
                                )

                                    Rp {{ number_format((float) $item->dana_keluar, 0, ',', '.') }}

                                @else

                                    -

                                @endif

                            </td>


                            {{-- KETERANGAN --}}
                            <td>
                                {{ $item->keterangan ?? '-' }}
                            </td>


                            {{-- AKSI --}}
                            <td>

                                <div class="sm-action">

                                    {{-- DETAIL --}}
                                    <a
                                        href="{{ route('suratmasuk.show', $item->id) }}"
                                        class="sm-action-btn sm-detail"
                                        title="Lihat Detail"
                                    >
                                        <i class="fa-solid fa-eye"></i>
                                    </a>


                                    {{-- EDIT --}}
                                    <a
                                        href="{{ route('suratmasuk.edit', $item->id) }}"
                                        class="sm-action-btn sm-edit"
                                        title="Edit Surat"
                                    >
                                        <i class="fa-solid fa-pen"></i>
                                    </a>


                                    {{-- HAPUS --}}
                                    <form
                                        action="{{ route('suratmasuk.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus surat ini?');"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="sm-action-btn sm-delete"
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
                                colspan="10"
                                style="text-align:center; padding:40px;"
                            >
                                Belum ada data surat masuk.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </main>

</div>

@endsection
