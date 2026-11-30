<?php

namespace App\Http\Controllers;

use App\Models\PpatSuratMasuk;
use Illuminate\Http\Request;

class PpatSuratMasukController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DATA SURAT MASUK PPAT
    |--------------------------------------------------------------------------
    */

    public function index()
{
    $suratMasuks = PpatSuratMasuk::orderBy(
        'tanggal_berkas',
        'desc'
    )->get();

    return view(
        'PPAT.suratmasuk.index',
        compact('suratMasuks')
    );
}


    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH SURAT
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('PPAT.suratmasuk.create');
    }


    /*
    |--------------------------------------------------------------------------
    | SIMPAN SURAT
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([

            'tanggal_berkas' => 'required|date',

            'nama_pemohon' => 'required|string|max:255',

            'data_berkas' => 'required|string',

            'diperoleh_dari' => 'required|string|max:255',

            'proses' => 'required|string|max:255',

            'dana_masuk' => 'nullable|numeric|min:0',

            'dana_keluar' => 'nullable|numeric|min:0',

            'keterangan' => 'nullable|string',

        ]);


        PpatSuratMasuk::create($validated);


        return redirect()
            ->route('ppat.suratmasuk.index')
            ->with(
                'success',
                'Data surat masuk PPAT berhasil ditambahkan.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | DETAIL
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $suratMasuk = PpatSuratMasuk::findOrFail($id);

        return view(
            'PPAT.suratmasuk.show',
            compact('suratMasuk')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | FORM EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $suratMasuk = PpatSuratMasuk::findOrFail($id);

        return view(
            'PPAT.suratmasuk.edit',
            compact('suratMasuk')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $suratMasuk = PpatSuratMasuk::findOrFail($id);


        $validated = $request->validate([

            'tanggal_berkas' => 'required|date',

            'nama_pemohon' => 'required|string|max:255',

            'data_berkas' => 'required|string',

            'diperoleh_dari' => 'required|string|max:255',

            'proses' => 'required|string|max:255',

            'dana_masuk' => 'nullable|numeric|min:0',

            'dana_keluar' => 'nullable|numeric|min:0',

            'keterangan' => 'nullable|string',

        ]);


        $suratMasuk->update($validated);


        return redirect()
            ->route('ppat.suratmasuk.index')
            ->with(
                'success',
                'Data surat masuk PPAT berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | HAPUS
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $suratMasuk = PpatSuratMasuk::findOrFail($id);

        $suratMasuk->delete();


        return redirect()
            ->route('ppat.suratmasuk.index')
            ->with(
                'success',
                'Data surat masuk PPAT berhasil dihapus.'
            );
    }
}