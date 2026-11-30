<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratKeluar;

class SuratKeluarController extends Controller
{
    // =====================================================
    // MENAMPILKAN DATA SURAT KELUAR
    // =====================================================
    public function index(Request $request)
    {
        $query = SuratKeluar::query();

        // SEARCH
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('nomor_surat', 'like', "%{$search}%")
                  ->orWhere('alamat_pengiriman', 'like', "%{$search}%")
                  ->orWhere('perihal', 'like', "%{$search}%")
                  ->orWhere('nama_petugas', 'like', "%{$search}%");

            });
        }

        $suratKeluar = $query->latest()->get();

        return view('suratkeluar.index', compact('suratKeluar'));
    }


    // =====================================================
    // FORM TAMBAH SURAT KELUAR
    // =====================================================
    public function create()
    {
        return view('suratkeluar.create');
    }


    // =====================================================
    // MENYIMPAN SURAT KELUAR
    // =====================================================
    public function store(Request $request)
    {
        $request->validate([
            'nomor_surat' => 'required',
            'tanggal_surat' => 'required|date',
            'perihal' => 'required',
            'alamat_pengiriman' => 'required',
            'nama_petugas' => 'required',
            'status_pengiriman' => 'required',
        ]);

        SuratKeluar::create([
            'nomor_surat' => $request->nomor_surat,
            'tanggal_surat' => $request->tanggal_surat,
            'perihal' => $request->perihal,
            'alamat_pengiriman' => $request->alamat_pengiriman,
            'nama_petugas' => $request->nama_petugas,
            'status_pengiriman' => $request->status_pengiriman,
        ]);

        return redirect()
            ->route('suratkeluar.index')
            ->with('success', 'Surat keluar berhasil disimpan.');
    }


    // =====================================================
    // MENAMPILKAN DETAIL SURAT
    // =====================================================
    public function show($id)
    {
        $surat = SuratKeluar::findOrFail($id);

        return view('suratkeluar.show', compact('surat'));
    }


    // =====================================================
    // FORM EDIT
    // =====================================================
    public function edit($id)
    {
        $surat = SuratKeluar::findOrFail($id);

        return view('suratkeluar.edit', compact('surat'));
    }


    // =====================================================
    // UPDATE SURAT
    // =====================================================
    public function update(Request $request, $id)
    {
        $request->validate([
            'nomor_surat' => 'required',
            'tanggal_surat' => 'required|date',
            'perihal' => 'required',
            'alamat_pengiriman' => 'required',
            'nama_petugas' => 'required',
            'status_pengiriman' => 'required',
        ]);

        $surat = SuratKeluar::findOrFail($id);

        $surat->update([
            'nomor_surat' => $request->nomor_surat,
            'tanggal_surat' => $request->tanggal_surat,
            'perihal' => $request->perihal,
            'alamat_pengiriman' => $request->alamat_pengiriman,
            'nama_petugas' => $request->nama_petugas,
            'status_pengiriman' => $request->status_pengiriman,
        ]);

        return redirect()
            ->route('suratkeluar.index')
            ->with('success', 'Surat keluar berhasil diperbarui.');
    }


    // =====================================================
    // HAPUS SURAT
    // =====================================================
    public function destroy($id)
    {
        $surat = SuratKeluar::findOrFail($id);

        $surat->delete();

        return redirect()
            ->route('suratkeluar.index')
            ->with('success', 'Surat keluar berhasil dihapus.');
    }
}