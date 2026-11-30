
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan PPAT</title>

    <style>
        @page {
            margin: 35px 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #222;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h1 {
            color: #214b80;
            font-size: 20px;
            margin: 0 0 5px;
        }

        .header h2 {
            color: #214b80;
            font-size: 13px;
            margin: 0 0 5px;
        }

        .header h3 {
            color: #214b80;
            font-size: 12px;
            margin: 5px 0;
        }

        .header p {
            margin-top: 10px;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: auto;
        }

        th, td {
            border: 1px solid #333;
            padding: 7px 5px;
            text-align: center;
            vertical-align: middle;
            word-wrap: break-word;
        }

        th {
            background-color: #214579;
            color: #fff;
            font-weight: bold;
        }

        .empty {
            padding: 18px;
            text-align: center;
        }

        .signature {
            margin-top: 45px;
            margin-left: 72%;
            text-align: center;
            width: 28%;
        }

        .signature p {
            margin-bottom: 45px;
        }

        .signature strong {
            white-space: nowrap;
        }
    </style>
</head>

<body>

<div class="header">
    <h1>KANTOR PPAT</h1>
    <h2>YATUN NURYATI, S.H., M.Kn.</h2>

    @if ($jenis === 'surat_masuk')
        <h3>LAPORAN SURAT MASUK PPAT</h3>
    @elseif ($jenis === 'surat_keluar')
        <h3>LAPORAN SURAT KELUAR PPAT</h3>
    @elseif ($jenis === 'klien')
        <h3>LAPORAN DATA KLIEN PPAT</h3>
    @endif

    <p>
        Periode:
        {{ \Carbon\Carbon::parse($mulai)->locale('id')->translatedFormat('d F Y') }}
        -
        {{ \Carbon\Carbon::parse($selesai)->locale('id')->translatedFormat('d F Y') }}
    </p>
</div>

{{-- SURAT MASUK PPAT --}}
@if ($jenis === 'surat_masuk')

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
        @forelse ($data as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                    {{ $item->tanggal_berkas
                        ? \Carbon\Carbon::parse($item->tanggal_berkas)->locale('id')->translatedFormat('d F Y')
                        : '-' }}
                </td>
                <td>{{ $item->nama_pemohon ?? '-' }}</td>
                <td>{{ $item->data_berkas ?? '-' }}</td>
                <td>{{ $item->diperoleh_dari ?? '-' }}</td>
                <td>{{ $item->proses ?? '-' }}</td>
                <td>
                    Rp {{ number_format((float) ($item->dana_masuk ?? 0), 0, ',', '.') }}
                </td>
                <td>
                    Rp {{ number_format((float) ($item->dana_keluar ?? 0), 0, ',', '.') }}
                </td>
                <td>{{ $item->keterangan ?? '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="9" class="empty">
                    Tidak ada data surat masuk PPAT pada periode tersebut.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

{{-- SURAT KELUAR PPAT --}}
@elseif ($jenis === 'surat_keluar')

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
        @forelse ($data as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>

                <td>
                    @php
                        $tanggal = $item->tanggal
                            ?? $item->tanggal_surat
                            ?? $item->tanggal_berkas
                            ?? $item->created_at
                            ?? null;
                    @endphp

                    {{ $tanggal
                        ? \Carbon\Carbon::parse($tanggal)->locale('id')->translatedFormat('d F Y')
                        : '-' }}
                </td>

                <td>{{ $item->nomor_surat ?? '-' }}</td>
                <td>{{ $item->alamat_pengiriman ?? '-' }}</td>
                <td>{{ $item->perihal ?? '-' }}</td>
                <td>{{ $item->nama_petugas ?? '-' }}</td>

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
                    Tidak ada data surat keluar PPAT pada periode tersebut.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

{{-- DATA KLIEN PPAT --}}
@elseif ($jenis === 'klien')

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Nama Klien</th>
            <th>No. Identitas</th>
            <th>Alamat</th>
            <th>Telepon</th>
            <th>Email</th>
            <th>Jenis Layanan</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($data as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>

                <td>
                    @php
                        $tanggal = $item->tanggal
                            ?? $item->created_at
                            ?? null;
                    @endphp

                    {{ $tanggal
                        ? \Carbon\Carbon::parse($tanggal)->locale('id')->translatedFormat('d F Y')
                        : '-' }}
                </td>

                <td>{{ $item->nama ?? '-' }}</td>
                <td>{{ $item->nik ?? '-' }}</td>
                <td>{{ $item->alamat ?? '-' }}</td>
                <td>{{ $item->telepon ?? '-' }}</td>
                <td>{{ $item->email ?? '-' }}</td>
                <td>{{ $item->jenis_layanan ?? '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="empty">
                    Tidak ada data klien PPAT pada periode tersebut.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@endif

<div class="signature">
    <p>
        Pasuruan,
        {{ \Carbon\Carbon::parse($selesai)->locale('id')->translatedFormat('d F Y') }}
    </p>

    <br><br>

    <strong>Yatun Nuryati, S.H., M.Kn.</strong>
</div>

</body>
</html>
