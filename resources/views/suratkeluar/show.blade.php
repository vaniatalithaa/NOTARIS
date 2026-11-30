<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Surat Keluar</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6fa;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        h1 {
            color: #173d73;
            margin-bottom: 30px;
        }

        .data {
            display: grid;
            grid-template-columns: 200px 1fr;
            gap: 15px;
        }

        .label {
            font-weight: bold;
            color: #173d73;
        }

        .value {
            color: #333;
        }

        .btn {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 25px;
            background: #173d73;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        .btn:hover {
            background: #0d2c59;
        }

        @media (max-width: 600px) {
            body { padding: 16px; }
            .container { padding: 20px 16px; border-radius: 11px; }
            h1 { margin-bottom: 22px; font-size: 25px; }
            .data { grid-template-columns: 1fr; gap: 6px; }
            .value { margin-bottom: 14px; overflow-wrap: anywhere; }
            .btn { display: block; width: 100%; margin-top: 20px; text-align: center; }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Detail Surat Keluar</h1>

    <div class="data">

        <div class="label">Nomor Surat</div>
        <div class="value">
            {{ $surat->nomor_surat }}
        </div>

        <div class="label">Tanggal Surat</div>
        <div class="value">
            {{ \Carbon\Carbon::parse($surat->tanggal_surat)->locale('id')->translatedFormat('d F Y') }}
        </div>

        <div class="label">Alamat Pengiriman</div>
        <div class="value">
            {{ $surat->alamat_pengiriman }}
        </div>

        <div class="label">Perihal</div>
        <div class="value">
            {{ $surat->perihal }}
        </div>

        <div class="label">Nama Petugas</div>
        <div class="value">
            {{ $surat->nama_petugas }}
        </div>

        <div class="label">Status Pengiriman</div>
        <div class="value">
            {{ $surat->status_pengiriman }}
        </div>

    </div>

    <a href="{{ route('suratkeluar.index') }}" class="btn">
        ← Kembali
    </a>

</div>

</body>
</html>
