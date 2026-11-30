<?php

namespace App\Http\Controllers;

use App\Models\PpatArsip;
use Illuminate\Http\Request;

class PpatArsipController extends Controller
{
    /**
     * Menampilkan daftar arsip PPAT
     */
    public function index()
    {
        $arsips = PpatArsip::latest()->get();

        return view('ppat.arsip.index', compact('arsips'));
    }

    /**
     * Menampilkan form tambah arsip
     */
    public function create()
    {
        return view('ppat.arsip.create');
    }

    /**
     * Menyimpan arsip baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori' => 'required|string|max:255',
            'nama_dokumen' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'file' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        if ($request->hasFile('file')) {
            $validated['file'] = $request
                ->file('file')
                ->store('ppat-arsip', 'public');
        }

        PpatArsip::create($validated);

        return redirect()
            ->route('ppat.arsip.index')
            ->with('success', 'Arsip berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail arsip
     */
    public function show(PpatArsip $arsip)
    {
        return view('ppat.arsip.show', compact('arsip'));
    }

    /**
     * Form edit arsip
     */
    public function edit(PpatArsip $arsip)
    {
        return view('ppat.arsip.edit', compact('arsip'));
    }

    /**
     * Update arsip
     */
    public function update(Request $request, PpatArsip $arsip)
    {
        $validated = $request->validate([
            'kategori' => 'required|string|max:255',
            'nama_dokumen' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        if ($request->hasFile('file')) {
            $validated['file'] = $request
                ->file('file')
                ->store('ppat-arsip', 'public');
        }

        $arsip->update($validated);

        return redirect()
            ->route('ppat.arsip.index')
            ->with('success', 'Arsip berhasil diperbarui.');
    }

    /**
     * Hapus arsip
     */
    public function destroy(PpatArsip $arsip)
    {
        $arsip->delete();

        return redirect()
            ->route('ppat.arsip.index')
            ->with('success', 'Arsip berhasil dihapus.');
    }
}