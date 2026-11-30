<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Laporan</title>

    <style>
        {!! file_get_contents(public_path('css/laporan-pdf.css')) !!}
    </style>

</head>

<body>

<div class="laporan">

    <!-- =========================
         HEADER
         ========================= -->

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


    <!-- =====================================================
         SURAT MASUK
         ===================================================== -->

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

                        <!-- NO -->
                        <td>
                            {{ $index + 1 }}
                        </td>


                        <!-- TANGGAL BERKAS -->
                        <td>
                            @if(!empty($item->tanggal_berkas))

                                {{ \Carbon\Carbon::parse($item->tanggal_berkas)->locale('id')->translatedFormat('d F Y') }}

                            @else

                                -

                            @endif
                        </td>


                        <!-- NAMA PEMOHON -->
                        <td>
                            {{ $item->nama_pemohon ?? '-' }}
                        </td>


                        <!-- DATA BERKAS -->
                        <td>
                            {{ $item->data_berkas ?? '-' }}
                        </td>


                        <!-- DIPEROLEH DARI -->
                        <td>
                            {{ $item->diperoleh_dari ?? '-' }}
                        </td>


                        <!-- PROSES -->
                        <td>
                            {{ $item->proses ?? '-' }}
                        </td>


                        <!-- DANA MASUK -->
                        <td>
                            @if(isset($item->dana_masuk) && $item->dana_masuk !== null && $item->dana_masuk !== '')

                                Rp {{ number_format((float) $item->dana_masuk, 0, ',', '.') }}

                            @else

                                Rp 0

                            @endif
                        </td>


                        <!-- DANA KELUAR -->
                        <td>
                            @if(isset($item->dana_keluar) && $item->dana_keluar !== null && $item->dana_keluar !== '')

                                Rp {{ number_format((float) $item->dana_keluar, 0, ',', '.') }}

                            @else

                                Rp 0

                            @endif
                        </td>


                        <!-- KETERANGAN -->
                        <td>
                            {{ $item->keterangan ?? '-' }}
                        </td>

                    </tr>


                @empty

                    <tr>

                        <td colspan="9" class="empty">
                            Tidak ada data pada periode tersebut.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>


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

                    {{-- NO --}}
                    <td>
                        {{ $index + 1 }}
                    </td>

                    {{-- TANGGAL --}}
                    <td>
                        @php
                            $tanggalSurat =
                                $item->tanggal
                                ?? $item->tanggal_surat
                                ?? $item->tanggal_berkas
                                ?? null;
                        @endphp

                        {{ $tanggalSurat
                            ? \Carbon\Carbon::parse($tanggalSurat)->locale('id')->translatedFormat('d F Y')
                            : '-' }}
                    </td>

                    {{-- NOMOR SURAT --}}
                    <td>
                        {{ $item->nomor_surat ?? '-' }}
                    </td>

                    {{-- ALAMAT PENGIRIMAN --}}
                    <td>
                        {{ $item->alamat_pengiriman ?? '-' }}
                    </td>

                    {{-- PERIHAL --}}
                    <td>
                        {{ $item->perihal ?? '-' }}
                    </td>

                    {{-- NAMA PETUGAS --}}
                    <td>
                        {{ $item->nama_petugas ?? '-' }}
                    </td>

                    {{-- STATUS --}}
                    <td>
                        {{ $item->status
                            ?? $item->status_surat
                            ?? $item->status_pengiriman
                            ?? '-' }}
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="7" class="empty">
                        Tidak ada data pada periode tersebut.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

            <!-- =====================================================
         DATA KLIEN
         ===================================================== -->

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

                        {{-- NO. IDENTITAS --}}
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
                        <td colspan="6" class="empty">
                            Tidak ada data klien pada periode tersebut.
                        </td>
                    </tr>

                @endforelse

            </tbody>

                </table>

    @endif

    <!-- =====================================================
         TANDA TANGAN
         ===================================================== -->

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

</body>

</html>
