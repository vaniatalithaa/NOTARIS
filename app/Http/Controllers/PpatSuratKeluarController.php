<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PpatSuratKeluar;

class PpatSuratKeluarController extends Controller
{
    // =====================================================
    // MENAMPILKAN DATA SURAT KELUAR PPAT
    // =====================================================
    public function index(Request $request)
    {
        // Hanya mengambil surat dengan jenis PPAT
        $query = PpatSuratKeluar::where('jenis', 'ppat');

        // PENCARIAN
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

        return view(
            'ppat.suratkeluar.index',
            compact('suratKeluar')
        );
    }


    // =====================================================
    // FORM TAMBAH SURAT KELUAR PPAT
    // =====================================================
    public function create()
    {
        return view('ppat.suratkeluar.create');
    }


    // =====================================================
    // SIMPAN SURAT KELUAR PPAT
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

        PpatSuratKeluar::create([
            'nomor_surat' => $request->nomor_surat,
            'tanggal_surat' => $request->tanggal_surat,
            'perihal' => $request->perihal,
            'alamat_pengiriman' => $request->alamat_pengiriman,
            'nama_petugas' => $request->nama_petugas,
            'status_pengiriman' => $request->status_pengiriman,
            'jenis' => 'ppat',
        ]);

        return redirect()
            ->route('ppat.suratkeluar.index')
            ->with('success', 'Surat keluar PPAT berhasil disimpan.');
    }


    // =====================================================
    // DETAIL SURAT KELUAR PPAT
    // =====================================================
    public function show($id)
    {
        $surat = PpatSuratKeluar::where('jenis', 'ppat')
            ->findOrFail($id);

        return view(
            'ppat.suratkeluar.show',
            compact('surat')
        );
    }


    // =====================================================
    // FORM EDIT SURAT KELUAR PPAT
    // =====================================================
    public function edit($id)
    {
        $surat = PpatSuratKeluar::where('jenis', 'ppat')
            ->findOrFail($id);

        return view(
            'ppat.suratkeluar.edit',
            compact('surat')
        );
    }


    // =====================================================
    // UPDATE SURAT KELUAR PPAT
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

        $surat = PpatSuratKeluar::where('jenis', 'ppat')
            ->findOrFail($id);

        $surat->update([
            'nomor_surat' => $request->nomor_surat,
            'tanggal_surat' => $request->tanggal_surat,
            'perihal' => $request->perihal,
            'alamat_pengiriman' => $request->alamat_pengiriman,
            'nama_petugas' => $request->nama_petugas,
            'status_pengiriman' => $request->status_pengiriman,
            'jenis' => 'ppat',
        ]);

        return redirect()
            ->route('ppat.suratkeluar.index')
            ->with('success', 'Surat keluar PPAT berhasil diperbarui.');
    }


    // =====================================================
    // HAPUS SURAT KELUAR PPAT
    // =====================================================
    public function destroy($id)
    {
        $surat = PpatSuratKeluar::where('jenis', 'ppat')
            ->findOrFail($id);

        $surat->delete();

        return redirect()
            ->route('ppat.suratkeluar.index')
            ->with('success', 'Surat keluar PPAT berhasil dihapus.');
    }
}