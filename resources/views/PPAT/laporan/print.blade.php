<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan PPAT</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 32px; color: #172f52; font-family: Arial, sans-serif; font-size: 12px; }
        .toolbar { display: flex; justify-content: flex-end; margin-bottom: 24px; }
        .toolbar button { border: 0; border-radius: 7px; padding: 10px 16px; background: #1f4c85; color: #fff; font-weight: 700; cursor: pointer; }
        .header { text-align: center; border-bottom: 2px solid #1f4c85; padding-bottom: 15px; margin-bottom: 22px; }
        h1 { margin: 0 0 6px; font-size: 23px; color: #1f4c85; }
        h2 { margin: 0 0 8px; font-size: 15px; }
        h3 { margin: 0; font-size: 14px; }
        .period { margin-top: 10px; color: #526b8e; }
        table { width: 100%; border-collapse: collapse; font-size: 11px; }
        th, td { border: 1px solid #b9c6d6; padding: 8px 6px; text-align: left; vertical-align: top; }
        th { background: #1f4c85; color: #fff; text-align: center; }
        td.center { text-align: center; }
        .empty { padding: 28px; color: #657b99; text-align: center; }
        .signature { width: 260px; margin: 44px 0 0 auto; text-align: center; line-height: 1.6; }
        .signature .space { height: 62px; }
        @media print { body { padding: 0; } .toolbar { display: none; } @page { size: A4 landscape; margin: 12mm; } }
    </style>
</head>
<body>
    <div class="toolbar"><button type="button" onclick="window.print()">Cetak Laporan</button></div>
    <header class="header">
        <h1>KANTOR PPAT</h1>
        <h2>YATUN NURYATI, S.H., M.Kn.</h2>
        <h3>
            @if($jenis === 'surat_masuk') LAPORAN SURAT MASUK PPAT
            @elseif($jenis === 'surat_keluar') LAPORAN SURAT KELUAR PPAT
            @else LAPORAN DATA KLIEN PPAT
            @endif
        </h3>
        <div class="period">Periode {{ \Carbon\Carbon::parse($mulai)->locale('id')->translatedFormat('d F Y') }} s.d. {{ \Carbon\Carbon::parse($selesai)->locale('id')->translatedFormat('d F Y') }}</div>
    </header>

    <table>
        <thead>
            @if($jenis === 'surat_masuk')
                <tr><th>No</th><th>Tanggal Berkas</th><th>Nama Pemohon</th><th>Data Berkas</th><th>Diperoleh Dari</th><th>Proses</th><th>Dana Masuk</th><th>Dana Keluar</th><th>Keterangan</th></tr>
            @elseif($jenis === 'surat_keluar')
                <tr><th>No</th><th>Tanggal</th><th>Nomor Surat</th><th>Alamat Pengiriman</th><th>Perihal</th><th>Nama Petugas</th><th>Status</th></tr>
            @else
                <tr><th>No</th><th>Tanggal</th><th>Nama Klien</th><th>No. Identitas</th><th>Alamat</th><th>Telepon</th><th>Email</th><th>Jenis Layanan</th></tr>
            @endif
        </thead>
        <tbody>
            @forelse($data as $index => $item)
                @if($jenis === 'surat_masuk')
                    <tr><td class="center">{{ $index + 1 }}</td><td>{{ $item->tanggal_berkas ? \Carbon\Carbon::parse($item->tanggal_berkas)->locale('id')->translatedFormat('d F Y') : '-' }}</td><td>{{ $item->nama_pemohon ?? '-' }}</td><td>{{ $item->data_berkas ?? '-' }}</td><td>{{ $item->diperoleh_dari ?? '-' }}</td><td>{{ $item->proses ?? '-' }}</td><td>Rp {{ number_format((float) ($item->dana_masuk ?? 0), 0, ',', '.') }}</td><td>Rp {{ number_format((float) ($item->dana_keluar ?? 0), 0, ',', '.') }}</td><td>{{ $item->keterangan ?? '-' }}</td></tr>
                @elseif($jenis === 'surat_keluar')
                    @php($tanggal = $item->tanggal ?? $item->tanggal_surat ?? $item->tanggal_berkas ?? $item->created_at)
                    <tr><td class="center">{{ $index + 1 }}</td><td>{{ $tanggal ? \Carbon\Carbon::parse($tanggal)->locale('id')->translatedFormat('d F Y') : '-' }}</td><td>{{ $item->nomor_surat ?? '-' }}</td><td>{{ $item->alamat_pengiriman ?? '-' }}</td><td>{{ $item->perihal ?? '-' }}</td><td>{{ $item->nama_petugas ?? '-' }}</td><td>{{ $item->status ?? $item->status_surat ?? $item->status_pengiriman ?? '-' }}</td></tr>
                @else
                    @php($tanggal = $item->tanggal ?? $item->created_at)
                    <tr><td class="center">{{ $index + 1 }}</td><td>{{ $tanggal ? \Carbon\Carbon::parse($tanggal)->locale('id')->translatedFormat('d F Y') : '-' }}</td><td>{{ $item->nama ?? '-' }}</td><td>{{ $item->nik ?? '-' }}</td><td>{{ $item->alamat ?? '-' }}</td><td>{{ $item->telepon ?? '-' }}</td><td>{{ $item->email ?? '-' }}</td><td>{{ $item->jenis_layanan ?? '-' }}</td></tr>
                @endif
            @empty
                <tr><td class="empty" colspan="{{ $jenis === 'surat_masuk' ? 9 : ($jenis === 'surat_keluar' ? 7 : 8) }}">Tidak ada data PPAT pada periode tersebut.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="signature">
        <div>Pasuruan, {{ \Carbon\Carbon::parse($selesai)->locale('id')->translatedFormat('d F Y') }}</div>
        <div class="space"></div>
        <strong>Yatun Nuryati, S.H., M.Kn.</strong>
    </div>
    <script>window.addEventListener('load', () => window.print());</script>
</body>
</html>
