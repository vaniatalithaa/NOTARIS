@extends('layouts.app')

@section('content')

<div class="wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">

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

        <ul>

            <!-- DASHBOARD -->
            <li>
                <a class="menu-link" href="{{ route('dashboard') }}">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- SURAT MASUK -->
            <li class="active">
                <a class="menu-link" href="{{ route('suratmasuk.index') }}">
                    <i class="fa-solid fa-inbox"></i>
                    <span>Surat Masuk</span>
                </a>
            </li>

            <!-- SURAT KELUAR -->
            <li>
                <a class="menu-link" href="{{ route('suratkeluar.index') }}">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>Surat Keluar</span>
                </a>
            </li>

            <!-- DATA KLIEN -->
            <li>
                <a class="menu-link" href="{{ route('klien.index') }}">
                    <i class="fa-solid fa-users"></i>
                    <span>Data Klien</span>
                </a>
            </li>

            <!-- ARSIP -->
            <li>
                <a class="menu-link" href="{{ route('arsip') }}">
                    <i class="fa-solid fa-box-archive"></i>
                    <span>Arsip Dokumen</span>
                </a>
            </li>

        </ul>

    </div>


    <!-- CONTENT -->
    <div class="content">

        <h1>Edit Surat Masuk</h1>

        <form
            action="{{ route('suratmasuk.update', $suratmasuk->id) }}"
            method="POST"
        >

            @csrf
            @method('PUT')


            <div class="edit-container">

                <div class="edit-form-grid">


                    <!-- TANGGAL BERKAS -->
                    <div class="edit-group">

                        <label>Tanggal Berkas</label>

                        <input
                            type="date"
                            name="tanggal_berkas"
                            value="{{ old('tanggal_berkas', $suratmasuk->tanggal_berkas) }}"
                            required
                        >

                    </div>


                    <!-- NAMA PEMOHON -->
                    <div class="edit-group">

                        <label>Nama Pemohon</label>

                        <input
                            type="text"
                            name="nama_pemohon"
                            value="{{ old('nama_pemohon', $suratmasuk->nama_pemohon) }}"
                            placeholder="Masukkan nama pemohon"
                            required
                        >

                    </div>


                    <!-- DATA BERKAS -->
                    <div class="edit-group">

                        <label>Data Berkas</label>

                        <input
                            type="text"
                            name="data_berkas"
                            value="{{ old('data_berkas', $suratmasuk->data_berkas) }}"
                            placeholder="Masukkan data berkas"
                            required
                        >

                    </div>


                    <!-- DIPEROLEH DARI -->
                    <div class="edit-group">

                        <label>Diperoleh Dari</label>

                        <input
                            type="text"
                            name="diperoleh_dari"
                            value="{{ old('diperoleh_dari', $suratmasuk->diperoleh_dari) }}"
                            placeholder="Masukkan sumber berkas"
                        >

                    </div>


                    <!-- PROSES -->
                    <div class="edit-group">

                        <label>Proses</label>

                        <input
                            type="text"
                            name="proses"
                            value="{{ old('proses', $suratmasuk->proses) }}"
                            placeholder="Masukkan proses"
                        >

                    </div>


                    <!-- DANA MASUK -->
                    <div class="edit-group">

                        <label>Dana Masuk</label>

                        <input
                            type="number"
                            name="dana_masuk"
                            value="{{ old('dana_masuk', $suratmasuk->dana_masuk) }}"
                            placeholder="Masukkan dana masuk"
                            min="0"
                            step="1"
                        >

                    </div>


                    <!-- DANA KELUAR -->
                    <div class="edit-group">

                        <label>Dana Keluar</label>

                        <input
                            type="number"
                            name="dana_keluar"
                            value="{{ old('dana_keluar', $suratmasuk->dana_keluar) }}"
                            placeholder="Masukkan dana keluar"
                            min="0"
                            step="1"
                        >

                    </div>


                    <!-- KETERANGAN -->
                    <div class="edit-group">

                        <label>Keterangan</label>

                        <input
                            type="text"
                            name="keterangan"
                            value="{{ old('keterangan', $suratmasuk->keterangan) }}"
                            placeholder="Masukkan keterangan"
                        >

                    </div>

                </div>


                <!-- BUTTON -->
                <div class="edit-button-box">

                    <a
                        href="{{ route('suratmasuk.index') }}"
                        class="edit-back-btn"
                    >
                        Kembali
                    </a>

                    <button
                        type="submit"
                        class="edit-save-btn"
                    >
                        Simpan Perubahan
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

@endsection