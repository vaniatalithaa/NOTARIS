<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $data;
    protected $jenis;
    protected $mulai;
    protected $selesai;

    public function __construct($data, $jenis, $mulai, $selesai)
    {
        $this->data = $data;
        $this->jenis = $jenis;
        $this->mulai = $mulai;
        $this->selesai = $selesai;
    }


    /*
    |--------------------------------------------------------------------------
    | DATA
    |--------------------------------------------------------------------------
    */

    public function collection()
    {
        return collect($this->data);
    }


    /*
    |--------------------------------------------------------------------------
    | JUDUL KOLOM
    |--------------------------------------------------------------------------
    */

    public function headings(): array
    {
        /*
        |--------------------------------------------------------------------------
        | SURAT MASUK
        |--------------------------------------------------------------------------
        */

        if ($this->jenis === 'surat_masuk') {

            return [
                'No',
                'Tanggal Berkas',
                'Nama Pemohon',
                'Data Berkas',
                'Diperoleh Dari',
                'Proses',
                'Dana Masuk',
                'Dana Keluar',
                'Keterangan',
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | SURAT KELUAR
        |--------------------------------------------------------------------------
        */

        if ($this->jenis === 'surat_keluar') {

            return [
                'No',
                'Tanggal',
                'Nomor Surat',
                'Alamat Pengiriman',
                'Perihal',
                'Nama Petugas',
                'Status',
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | DATA KLIEN
        |--------------------------------------------------------------------------
        */

        if ($this->jenis === 'klien') {

            return [
                'No',
                'Nama',
                'NIK',
                'Alamat',
                'Telepon',
                'Email',
            ];
        }


        return [];
    }


    /*
    |--------------------------------------------------------------------------
    | MAPPING DATA
    |--------------------------------------------------------------------------
    */

    public function map($item): array
    {
        static $no = 0;

        $no++;


        /*
        |--------------------------------------------------------------------------
        | SURAT MASUK
        |--------------------------------------------------------------------------
        */

        if ($this->jenis === 'surat_masuk') {

            return [
                $no,

                $item->tanggal_berkas
                    ? \Carbon\Carbon::parse($item->tanggal_berkas)
                        ->locale('id')->translatedFormat('d F Y')
                    : '-',

                $item->nama_pemohon ?? '-',

                $item->data_berkas ?? '-',

                $item->diperoleh_dari ?? '-',

                $item->proses ?? '-',

                $item->dana_masuk ?? 0,

                $item->dana_keluar ?? 0,

                $item->keterangan ?? '-',
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | SURAT KELUAR
        |--------------------------------------------------------------------------
        */

        if ($this->jenis === 'surat_keluar') {

            /*
            |--------------------------------------------------------------------------
            | TANGGAL
            |--------------------------------------------------------------------------
            |
            | Ambil tanggal dari beberapa kemungkinan field.
            | Field pertama yang memiliki nilai akan digunakan.
            |
            */

            $tanggal =
                $item->tanggal
                ?? $item->tanggal_surat
                ?? $item->tanggal_berkas
                ?? null;


            /*
            |--------------------------------------------------------------------------
            | STATUS
            |--------------------------------------------------------------------------
            |
            | Ambil status dari field yang tersedia.
            |
            */

            $status =
                $item->status
                ?? $item->status_surat
                ?? $item->status_pengiriman
                ?? $item->proses
                ?? null;


            return [

                /*
                | No
                */
                $no,


                /*
                | Tanggal
                */
                $tanggal
                    ? \Carbon\Carbon::parse($tanggal)
                        ->locale('id')->translatedFormat('d F Y')
                    : '-',


                /*
                | Nomor Surat
                */
                $item->nomor_surat ?? '-',


                /*
                | Alamat Pengiriman
                */
                $item->alamat_pengiriman
                    ?? $item->tujuan
                    ?? '-',


                /*
                | Perihal
                */
                $item->perihal ?? '-',


                /*
                | Nama Petugas
                */
                $item->nama_petugas
                    ?? $item->petugas
                    ?? '-',


                /*
                | Status
                */
                $status ?? '-',
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | DATA KLIEN
        |--------------------------------------------------------------------------
        */

        if ($this->jenis === 'klien') {

            return [
                $no,

                $item->nama ?? '-',

                $item->nik ?? '-',

                $item->alamat ?? '-',

                $item->telepon ?? '-',

                $item->email ?? '-',
            ];
        }


        return [];
    }


    /*
    |--------------------------------------------------------------------------
    | STYLE EXCEL
    |--------------------------------------------------------------------------
    */

    public function styles(Worksheet $sheet)
    {
        /*
        | Header bold
        */

        $sheet->getStyle('A1:Z1')
            ->getFont()
            ->setBold(true);


        /*
        | Header rata tengah
        */

        $sheet->getStyle('A1:Z1')
            ->getAlignment()
            ->setHorizontal('center');


        /*
        | Auto size kolom
        */

        foreach (range('A', 'Z') as $column) {

            $sheet->getColumnDimension($column)
                ->setAutoSize(true);
        }


        return [];
    }
}
