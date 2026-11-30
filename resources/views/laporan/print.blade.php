<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Cetak Laporan</title>

    <link
        rel="stylesheet"
        href="{{ asset('css/laporan-print.css') }}"
    >

</head>


<body>

<div class="print-container">

    {{-- =========================================================
         HEADER
    ========================================================== --}}

    <div class="header">

        <h1>KANTOR NOTARIS</h1>

        <h2>YATUN NURYATI, S.H., M.Kn.</h2>


        @if($jenis === 'surat_masuk')

            <h3>LAPORAN SURAT MASUK</h3>

        @elseif($jenis === 'surat_keluar')

            <h3>LAPORAN SURAT KELUAR</h3>

        @elseif($jenis === 'klien')

            <h3>LAPORAN DATA KLIEN</h3>

        @endif


        <p>

            Periode:

            {{ \Carbon\Carbon::parse($mulai)->locale('id')->translatedFormat('d F Y') }}

            -

            {{ \Carbon\Carbon::parse($selesai)->locale('id')->translatedFormat('d F Y') }}

        </p>

    </div>



    {{-- =========================================================
         SURAT MASUK
    ========================================================== --}}

    @if($jenis === 'surat_masuk')

        <table>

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

                </tr>

            </thead>


            <tbody>

                @forelse($data as $index => $item)

                    <tr>

                        <td>
                            {{ $index + 1 }}
                        </td>


                        <td>

                            @if($item->tanggal_berkas)

                                {{ \Carbon\Carbon::parse($item->tanggal_berkas)->locale('id')->translatedFormat('d F Y') }}

                            @else

                                -

                            @endif

                        </td>


                        <td>
                            {{ $item->nama_pemohon ?? '-' }}
                        </td>


                        <td>
                            {{ $item->data_berkas ?? '-' }}
                        </td>


                        <td>
                            {{ $item->diperoleh_dari ?? '-' }}
                        </td>


                        <td>
                            {{ $item->proses ?? '-' }}
                        </td>


                        <td>
                            {{ $item->dana_masuk ?? 0 }}
                        </td>


                        <td>
                            {{ $item->dana_keluar ?? 0 }}
                        </td>


                        <td>
                            {{ $item->keterangan ?? '-' }}
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="9">

                            Tidak ada data surat masuk pada periode tersebut.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>



    {{-- =========================================================
         SURAT KELUAR
    ========================================================== --}}

    @elseif($jenis === 'surat_keluar')

        <table>

            <thead>

                <tr>

                    <th>No</th>

                    <th>Tanggal</th>

                    <th>Nomor Surat</th>

                    <th>Alamat Pengiriman</th>

                    <th>Perihal</th>

                    <th>Nama Petugas</th>

                    <th>Status</th>

                </tr>

            </thead>


            <tbody>

                @forelse($data as $index => $item)

                    <tr>

                        <td>
                            {{ $index + 1 }}
                        </td>


                        <td>

                            @if($item->tanggal)

                                {{ \Carbon\Carbon::parse($item->tanggal)->locale('id')->translatedFormat('d F Y') }}

                            @else

                                -

                            @endif

                        </td>


                        <td>
                            {{ $item->nomor_surat ?? '-' }}
                        </td>


                        <td>
                            {{ $item->alamat_pengiriman ?? '-' }}
                        </td>


                        <td>
                            {{ $item->perihal ?? '-' }}
                        </td>


                        <td>
                            {{ $item->nama_petugas ?? '-' }}
                        </td>


                        <td>
                            {{ $item->status ?? '-' }}
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7">

                            Tidak ada data surat keluar pada periode tersebut.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>



    {{-- =========================================================
         DATA KLIEN
    ========================================================== --}}

    @elseif($jenis === 'klien')

        <table>

            <thead>

                <tr>

                    <th>No</th>

                    <th>Tanggal</th>

                    <th>Nama Klien</th>

                    <th>No. Identitas</th>

                    <th>Telepon</th>

                    <th>Jenis Layanan</th>

                </tr>

            </thead>


            <tbody>

                @forelse($data as $index => $item)

                    <tr>

                        <td>
                            {{ $index + 1 }}
                        </td>


                        {{-- TANGGAL KLIEN DIBUAT --}}

                        <td>

                            @if($item->created_at)

                                {{ \Carbon\Carbon::parse($item->created_at)->locale('id')->translatedFormat('d F Y') }}

                            @else

                                -

                            @endif

                        </td>


                        <td>
                            {{ $item->nama ?? '-' }}
                        </td>


                        <td>
                            {{ $item->nik ?? '-' }}
                        </td>


                        <td>
                            {{ $item->telepon ?? '-' }}
                        </td>


                        <td>
                            {{ $item->jenis_layanan ?? '-' }}
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6">

                            Tidak ada data klien pada periode tersebut.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    @endif



    {{-- =========================================================
         TANDA TANGAN
    ========================================================== --}}

    <div class="signature">

        <p>

            Pasuruan,

            {{ \Carbon\Carbon::parse($selesai)->locale('id')->translatedFormat('d F Y') }}

        </p>


        <br>
        <br>
        <br>


        <strong>
            Yatun Nuryati, S.H., M.Kn.
        </strong>

    </div>


</div>



{{-- =========================================================
     OTOMATIS CETAK
========================================================== --}}

<script>

window.onload = function () {

    window.print();

};

</script>


</body>

</html>
