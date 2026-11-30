<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use App\Models\PpatSuratMasuk;
use App\Models\PpatSuratKeluar;
use App\Models\PpatKlien;
use App\Exports\LaporanExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class PpatLaporanController extends Controller
{
    /**
     * Halaman utama laporan PPAT.
     */
    public function index()
    {
        return view('PPAT.laporan.index');
    }

    /**
     * Generate PDF khusus PPAT.
     */
    public function generate(Request $request)
    {
        $validated = $request->validate([
            'jenis' => 'required|in:surat_masuk,surat_keluar,klien',
            'mulai' => 'required|date',
            'selesai' => 'required|date|after_or_equal:mulai',
            'format' => 'required|in:pdf,excel,print',
        ]);

        $jenis = $validated['jenis'];
        $mulai = $validated['mulai'];
        $selesai = $validated['selesai'];

        $data = collect();

        /*
         * SURAT MASUK PPAT
         */
        if ($jenis === 'surat_masuk') {
            $model = new PpatSuratMasuk();

            $kolomTanggal = $this->pilihKolomTanggal(
                $model->getTable(),
                ['tanggal_berkas', 'tanggal', 'created_at']
            );

            $query = PpatSuratMasuk::query();

            if ($kolomTanggal === 'created_at') {
                $query->whereBetween($kolomTanggal, [
                    $mulai . ' 00:00:00',
                    $selesai . ' 23:59:59',
                ]);
            } elseif ($kolomTanggal) {
                $query->whereBetween($kolomTanggal, [
                    $mulai,
                    $selesai,
                ]);
            }

            if ($kolomTanggal) {
                $query->orderBy($kolomTanggal, 'asc');
            }

            $data = $query->get();
        }

        /*
         * SURAT KELUAR PPAT
         */
        elseif ($jenis === 'surat_keluar') {
            $model = new PpatSuratKeluar();

            $kolomTanggal = $this->pilihKolomTanggal(
                $model->getTable(),
                ['tanggal', 'tanggal_surat', 'tanggal_berkas', 'created_at']
            );

            // Surat keluar PPAT berbagi tabel dengan Notaris, tetapi selalu
            // diberi penanda jenis=ppat agar laporan tidak tercampur.
            $query = PpatSuratKeluar::where('jenis', 'ppat');

            if ($kolomTanggal === 'created_at') {
                $query->whereBetween($kolomTanggal, [
                    $mulai . ' 00:00:00',
                    $selesai . ' 23:59:59',
                ]);
            } elseif ($kolomTanggal) {
                $query->whereBetween($kolomTanggal, [
                    $mulai,
                    $selesai,
                ]);
            }

            if ($kolomTanggal) {
                $query->orderBy($kolomTanggal, 'asc');
            }

            $data = $query->get();
        }

        /*
         * DATA KLIEN PPAT
         */
        elseif ($jenis === 'klien') {
            $model = new PpatKlien();

            $kolomTersedia = Schema::getColumnListing(
                $model->getTable()
            );

            $query = PpatKlien::query();

            if (
                in_array('tanggal', $kolomTersedia, true) &&
                in_array('created_at', $kolomTersedia, true)
            ) {
                $query->where(function ($q) use ($mulai, $selesai) {
                    $q->whereBetween('tanggal', [
                        $mulai,
                        $selesai,
                    ])->orWhere(function ($subQuery) use (
                        $mulai,
                        $selesai
                    ) {
                        $subQuery
                            ->whereNull('tanggal')
                            ->whereBetween('created_at', [
                                $mulai . ' 00:00:00',
                                $selesai . ' 23:59:59',
                            ]);
                    });
                });

                $query->orderByRaw(
                    'COALESCE(tanggal, DATE(created_at)) ASC'
                );
            } elseif (in_array('tanggal', $kolomTersedia, true)) {
                $query->whereBetween('tanggal', [
                    $mulai,
                    $selesai,
                ])->orderBy('tanggal', 'asc');
            } elseif (in_array('created_at', $kolomTersedia, true)) {
                $query->whereBetween('created_at', [
                    $mulai . ' 00:00:00',
                    $selesai . ' 23:59:59',
                ])->orderBy('created_at', 'asc');
            }

            $data = $query->get();
        }

        $viewData = [
            'data' => $data,
            'jenis' => $jenis,
            'mulai' => $mulai,
            'selesai' => $selesai,
        ];

        if ($validated['format'] === 'excel') {
            return Excel::download(
                new LaporanExport($data, $jenis, $mulai, $selesai),
                'laporan-ppat-' . $jenis . '-' . $mulai . '-sampai-' . $selesai . '.xlsx'
            );
        }

        if ($validated['format'] === 'print') {
            return view('PPAT.laporan.print', $viewData);
        }

        $pdf = Pdf::loadView('PPAT.laporan.pdf', $viewData)
            ->setPaper('a4', 'landscape');

        return $pdf->download(
            'laporan-ppat-' . $jenis . '-' .
            $mulai . '-sampai-' . $selesai . '.pdf'
        );
    }

    /**
     * Memilih kolom tanggal yang tersedia
     * pada tabel database.
     */
    private function pilihKolomTanggal(
        string $tabel,
        array $pilihan
    ): ?string {
        $kolomTersedia = Schema::getColumnListing($tabel);

        foreach ($pilihan as $kolom) {
            if (in_array($kolom, $kolomTersedia, true)) {
                return $kolom;
            }
        }

        return null;
    }
}
