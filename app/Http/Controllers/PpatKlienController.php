<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PpatKlien;

class PpatKlienController extends Controller
{
    // MENAMPILKAN DATA KLIEN PPAT
    public function index(Request $request)
    {
        $query = PpatKlien::query();

        // PENCARIAN
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('telepon', 'like', "%{$search}%")
                  ->orWhere('jenis_layanan', 'like', "%{$search}%");

            });
        }

        $kliens = $query->latest()->get();

        return view(
            'PPAT.klien.index',
            compact('kliens')
        );
    }


    // FORM TAMBAH KLIEN
    public function create()
    {
        return view('PPAT.klien.create');
    }


    // SIMPAN KLIEN
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nik' => 'required',
            'telepon' => 'required',
            'jenis_layanan' => 'required',
        ]);

        PpatKlien::create([
            'nama' => $request->nama,
            'nik' => $request->nik,
            'telepon' => $request->telepon,
            'jenis_layanan' => $request->jenis_layanan,
        ]);

        return redirect()
            ->route('ppat.klien.index')
            ->with('success', 'Data klien PPAT berhasil ditambahkan.');
    }


    // DETAIL KLIEN
    public function show($id)
    {
        $klien = PpatKlien::findOrFail($id);

        return view(
            'PPAT.klien.show',
            compact('klien')
        );
    }


    // FORM EDIT
    public function edit($id)
    {
        $klien = PpatKlien::findOrFail($id);

        return view(
            'PPAT.klien.edit',
            compact('klien')
        );
    }


    // UPDATE KLIEN
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'nik' => 'required',
            'telepon' => 'required',
            'jenis_layanan' => 'required',
        ]);

        $klien = PpatKlien::findOrFail($id);

        $klien->update([
            'nama' => $request->nama,
            'nik' => $request->nik,
            'telepon' => $request->telepon,
            'jenis_layanan' => $request->jenis_layanan,
        ]);

        return redirect()
            ->route('ppat.klien.index')
            ->with('success', 'Data klien PPAT berhasil diperbarui.');
    }


    // HAPUS KLIEN
    public function destroy($id)
    {
        $klien = PpatKlien::findOrFail($id);

        $klien->delete();

        return redirect()
            ->route('ppat.klien.index')
            ->with('success', 'Data klien PPAT berhasil dihapus.');
    }
}