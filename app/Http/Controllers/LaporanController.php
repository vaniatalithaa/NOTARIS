<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratMasuk;
use App\Models\SuratKeluar;
use App\Models\Klien;
use App\Exports\LaporanExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN LAPORAN
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        // Tampilkan semua data surat masuk
        // sama seperti yang ada di halaman Surat Masuk
        $data = SuratMasuk::orderBy('tanggal_berkas', 'desc')->get();

        return view('laporan.index', compact('data'));
    }


    /*
    |--------------------------------------------------------------------------
    | GENERATE LAPORAN
    |--------------------------------------------------------------------------
    */

    public function generate(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'jenis'   => 'required|in:surat_masuk,surat_keluar,klien',
            'mulai'   => 'required|date',
            'selesai' => 'required|date|after_or_equal:mulai',
            'format'  => 'required|in:pdf,excel,print',
        ]);


        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA REQUEST
        |--------------------------------------------------------------------------
        */

        $jenis   = $request->jenis;
        $mulai   = $request->mulai;
        $selesai = $request->selesai;
        $format  = $request->format;


        /*
        |--------------------------------------------------------------------------
        | DATA LAPORAN
        |--------------------------------------------------------------------------
        */

        $data = collect();


        /*
        |--------------------------------------------------------------------------
        | SURAT MASUK
        |--------------------------------------------------------------------------
        */

        if ($jenis === 'surat_masuk') {

            $data = SuratMasuk::whereDate(
                'tanggal_berkas',
                '>=',
                $mulai
            )
            ->whereDate(
                'tanggal_berkas',
                '<=',
                $selesai
            )
            ->orderBy(
                'tanggal_berkas',
                'asc'
            )
            ->get();
        }


        /*
/*
|--------------------------------------------------------------------------
| SURAT KELUAR
|--------------------------------------------------------------------------
*/

elseif ($jenis === 'surat_keluar') {

    // Data PPAT memakai penanda jenis=ppat pada tabel yang sama.
    // Laporan Notaris tidak boleh mengambil data tersebut.
    $semuaSuratKeluar = SuratKeluar::where(function ($query) {
        $query->whereNull('jenis')->orWhere('jenis', '!=', 'ppat');
    })->orderBy('id', 'asc')->get();

    // Filter berdasarkan tanggal
    $data = $semuaSuratKeluar->filter(function ($item) use ($mulai, $selesai) {

        // Coba beberapa kemungkinan nama kolom tanggal
        $tanggal = $item->tanggal
            ?? $item->tanggal_surat
            ?? $item->tanggal_berkas
            ?? $item->created_at;

        // Kalau tanggal tidak ada, jangan tampilkan
        if (!$tanggal) {
            return false;
        }

        try {

            $tanggalItem = \Carbon\Carbon::parse($tanggal)->startOfDay();

            $tanggalMulai = \Carbon\Carbon::parse($mulai)->startOfDay();

            $tanggalSelesai = \Carbon\Carbon::parse($selesai)->endOfDay();

            return $tanggalItem->between(
                $tanggalMulai,
                $tanggalSelesai
            );

        } catch (\Exception $e) {

            return false;

        }

    })->values();
}

        /*
|--------------------------------------------------------------------------
| DATA KLIEN
|--------------------------------------------------------------------------
*/

elseif ($jenis === 'klien') {

    $data = Klien::whereDate(
        'created_at',
        '>=',
        $mulai
    )
    ->whereDate(
        'created_at',
        '<=',
        $selesai
    )
    ->orderBy(
        'created_at',
        'asc'
    )
    ->get();
}


        /*
        |--------------------------------------------------------------------------
        | PDF
        |--------------------------------------------------------------------------
        */

        if ($format === 'pdf') {

            $pdf = Pdf::loadView(
                'laporan.pdf',
                [
                    'data'    => $data,
                    'jenis'   => $jenis,
                    'mulai'   => $mulai,
                    'selesai' => $selesai,
                ]
            );

            // Ukuran A4 landscape
            $pdf->setPaper('A4', 'landscape');

            return $pdf->download(
                'laporan-' .
                $jenis .
                '-' .
                $mulai .
                '-sampai-' .
                $selesai .
                '.pdf'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | EXCEL
        |--------------------------------------------------------------------------
        */

        if ($format === 'excel') {

            return Excel::download(
                new LaporanExport(
                    $data,
                    $jenis,
                    $mulai,
                    $selesai
                ),
                'laporan-' .
                $jenis .
                '-' .
                $mulai .
                '-sampai-' .
                $selesai .
                '.xlsx'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | CETAK LANGSUNG
        |--------------------------------------------------------------------------
        */

        if ($format === 'print') {

            return view(
                'laporan.print',
                [
                    'data'    => $data,
                    'jenis'   => $jenis,
                    'mulai'   => $mulai,
                    'selesai' => $selesai,
                ]
            );
        }


        /*
        |--------------------------------------------------------------------------
        | JIKA FORMAT TIDAK VALID
        |--------------------------------------------------------------------------
        */

        return back()->with(
            'error',
            'Format laporan tidak valid.'
        );
    }
}
