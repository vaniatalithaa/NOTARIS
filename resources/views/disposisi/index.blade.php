@extends('layouts.app')

@section('content')

<div class="disposisi-layout">

    <!-- =========================
         SIDEBAR
    ========================== -->

    <aside class="disposisi-sidebar">

        <div class="logo">

            <img src="{{ asset('images/logo.png') }}" alt="Logo">

            <h3>
                KANTOR <br>
                NOTARIS
            </h3>

            <small>
                YATUN NURYATI,<br>
                S.H., M.Kn.
            </small>

        </div>


        <ul class="sidebar-menu">

            <!-- DASHBOARD -->

            <li>
                <a href="{{ route('dashboard.notaris') }}">

                    <i class="fa-solid fa-house"></i>

                    <span>Dashboard</span>

                </a>
            </li>


            <!-- SURAT MASUK -->

            <li>
                <a href="{{ route('suratmasuk.index') }}">

                    <i class="fa-solid fa-inbox"></i>

                    <span>Surat Masuk</span>

                </a>
            </li>


            <!-- SURAT KELUAR -->

            <li>
                <a href="{{ route('suratkeluar.index') }}">

                    <i class="fa-solid fa-file-export"></i>

                    <span>Surat Keluar</span>

                </a>
            </li>


            <!-- DATA KLIEN -->

            <li>
                <a href="{{ route('klien.index') }}">

                    <i class="fa-solid fa-users"></i>

                    <span>Data Klien</span>

                </a>
            </li>


            <!-- DISPOSISI -->

            <li class="active">
                <a href="{{ route('disposisi') }}">

                    <i class="fa-solid fa-folder-open"></i>

                    <span>Disposisi</span>

                </a>
            </li>


            <!-- ARSIP -->

            <li>
                <a href="{{ route('arsip') }}">

                    <i class="fa-solid fa-box-archive"></i>

                    <span>Arsip Dokumen</span>

                </a>
            </li>


            <!-- LAPORAN -->

            <li>
                <a href="{{ route('laporan') }}">

                    <i class="fa-solid fa-file-lines"></i>

                    <span>Laporan</span>

                </a>
            </li>


            <!-- PENGATURAN -->

            <li>
                <a href="#">

                    <i class="fa-solid fa-gear"></i>

                    <span>Pengaturan</span>

                </a>
            </li>

        </ul>

    </aside>



    <!-- =========================
         KONTEN UTAMA
    ========================== -->

    <main class="disposisi-content">

        <h1>
            Alur Disposisi Surat Masuk
        </h1>


        <p class="breadcrumb">
            Dashboard / Disposisi / Alur Disposisi
        </p>



        <!-- =========================
             ALUR DISPOSISI
        ========================== -->

        <div class="flow-container">


            <!-- SURAT MASUK -->

            <div class="flow-card blue">

                <i class="fa-regular fa-envelope"></i>

                <h3>
                    Surat Masuk
                </h3>

                <p>
                    Surat diterima dan dicatat
                    dalam sistem.
                </p>

                <span>
                    Status: Baru
                </span>

            </div>


            <!-- PANAH -->

            <div class="flow-arrow">

                <i class="fa-solid fa-arrow-right"></i>

            </div>



            <!-- VERIFIKASI -->

            <div class="flow-card orange">

                <i class="fa-regular fa-circle-check"></i>

                <h3>
                    Verifikasi
                </h3>

                <p>
                    Pemeriksaan kelengkapan
                    surat dan lampiran.
                </p>

                <span>
                    Status: Diproses
                </span>

            </div>


            <!-- PANAH -->

            <div class="flow-arrow">

                <i class="fa-solid fa-arrow-right"></i>

            </div>



            <!-- PEMERIKSAAN -->

            <div class="flow-card purple">

                <i class="fa-regular fa-user"></i>

                <h3>
                    Pemeriksaan
                </h3>

                <p>
                    Surat diperiksa oleh
                    bagian terkait.
                </p>

                <span>
                    Status: Diproses
                </span>

            </div>


            <!-- PANAH -->

            <div class="flow-arrow">

                <i class="fa-solid fa-arrow-right"></i>

            </div>



            <!-- PERSETUJUAN -->

            <div class="flow-card green">

                <i class="fa-regular fa-file"></i>

                <h3>
                    Persetujuan Notaris
                </h3>

                <p>
                    Notaris memberikan
                    persetujuan.
                </p>

                <span>
                    Status: Diproses
                </span>

            </div>


            <!-- PANAH -->

            <div class="flow-arrow">

                <i class="fa-solid fa-arrow-right"></i>

            </div>



            <!-- ARSIP -->

            <div class="flow-card cyan">

                <i class="fa-regular fa-folder"></i>

                <h3>
                    Arsip
                </h3>

                <p>
                    Surat disimpan secara
                    digital.
                </p>

                <span>
                    Status: Selesai
                </span>

            </div>

        </div>



        <!-- =========================
             TABEL DISPOSISI
        ========================== -->

        <div class="table-box">

            <h2>
                Daftar Disposisi
            </h2>


            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>Nomor Surat</th>

                            <th>Tanggal</th>

                            <th>Dari Tahap</th>

                            <th>Ke Tahap</th>

                            <th>Petugas</th>

                            <th>Waktu</th>

                        </tr>

                    </thead>


                    <tbody>

                        <tr>

                            <td>1</td>

                            <td>SM/01/2025</td>

                            <td>21/05/2025</td>

                            <td>Surat Masuk</td>

                            <td>Verifikasi</td>

                            <td>Admin</td>

                            <td>
                                21/05/2025<br>
                                09:10
                            </td>

                        </tr>


                        <tr>

                            <td>2</td>

                            <td>SM/02/2025</td>

                            <td>21/05/2025</td>

                            <td>Verifikasi</td>

                            <td>Pemeriksaan</td>

                            <td>Staf Legal</td>

                            <td>
                                21/05/2025<br>
                                10:15
                            </td>

                        </tr>


                        <tr>

                            <td>3</td>

                            <td>SM/03/2025</td>

                            <td>21/05/2025</td>

                            <td>Pemeriksaan</td>

                            <td>Persetujuan Notaris</td>

                            <td>Notaris</td>

                            <td>
                                21/05/2025<br>
                                11:30
                            </td>

                        </tr>


                        <tr>

                            <td>4</td>

                            <td>SM/04/2025</td>

                            <td>21/05/2025</td>

                            <td>Persetujuan Notaris</td>

                            <td>Arsip</td>

                            <td>Arsiparis</td>

                            <td>
                                21/05/2025<br>
                                13:00
                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</div>

@endsection