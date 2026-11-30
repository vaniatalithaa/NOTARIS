<?php

namespace App\Http\Controllers;

use App\Models\Klien;
use Illuminate\Http\Request;

class KlienController extends Controller
{
    /**
     * Menampilkan halaman Data Klien
     */
    public function index(Request $request)
    {
        // Ambil semua data klien
        $kliens = Klien::orderBy('id', 'asc')->get();

        // Jika ada klien yang dipilih
        if ($request->filled('klien')) {

            $klien = Klien::find($request->klien);

        } else {

            // Jika tidak ada yang dipilih,
            // tampilkan klien pertama
            $klien = $kliens->first();
        }

        return view('klien.index', compact('kliens', 'klien'));
    }


    /**
     * Form tambah klien
     */
    public function create()
    {
        return view('klien.create');
    }


    /**
     * Menyimpan data klien baru
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'          => 'required|string|max:255',
            'nik'           => 'nullable|string|max:255',
            'telepon'       => 'nullable|string|max:255',
            'email'         => 'nullable|email|max:255',
            'jenis_layanan' => 'required|string|max:255',
            'alamat'        => 'nullable|string',
        ]);

        Klien::create($data);

        return redirect()
            ->route('klien.index')
            ->with('success', 'Data klien berhasil ditambahkan.');
    }


    /**
     * Menampilkan detail klien
     */
    public function show(Klien $klien)
    {
        return view('klien.show', compact('klien'));
    }


    /**
     * Form edit klien
     */
    public function edit(Klien $klien)
    {
        return view('klien.edit', compact('klien'));
    }


    /**
     * Memperbarui data klien
     */
    public function update(Request $request, Klien $klien)
    {
        $data = $request->validate([
            'nama'          => 'required|string|max:255',
            'nik'           => 'nullable|string|max:255',
            'telepon'       => 'nullable|string|max:255',
            'email'         => 'nullable|email|max:255',
            'jenis_layanan' => 'required|string|max:255',
            'alamat'        => 'nullable|string',
        ]);

        $klien->update($data);

        return redirect()
            ->route('klien.index', [
                'klien' => $klien->id
            ])
            ->with('success', 'Data klien berhasil diperbarui.');
    }


    /**
     * Menghapus data klien
     */
    public function destroy(Klien $klien)
    {
        $klien->delete();

        return redirect()
            ->route('klien.index')
            ->with('success', 'Data klien berhasil dihapus.');
    }
}