<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArsipController extends Controller
{
    /**
     * Menampilkan daftar arsip
     */
    public function index()
    {
        $arsips = Arsip::latest()->get();

        return view('arsip.index', compact('arsips'));
    }


    /**
     * Halaman tambah arsip
     */
    public function create()
    {
        return view('arsip.create');
    }


    /**
     * Menyimpan arsip baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'kategori' => 'required|string|max:255',
            'nama_dokumen' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        // Ambil file
        $file = $request->file('file');

        // Simpan file ke storage/app/public/arsip
        $filePath = $file->store('arsip', 'public');

        // Simpan data ke database
        Arsip::create([
            'kategori' => $request->kategori,
            'nama_dokumen' => $request->nama_dokumen,
            'tanggal' => $request->tanggal,
            'file' => $filePath,
            'ukuran' => $file->getSize(),
        ]);

        return redirect()
            ->route('arsip')
            ->with('success', 'Arsip berhasil disimpan.');
    }


   /**
 * DOWNLOAD FILE
 */
public function download($id)
{
    $arsip = Arsip::findOrFail($id);

    // Pastikan file ada
    if (!Storage::disk('public')->exists($arsip->file)) {
        abort(404, 'File arsip tidak ditemukan.');
    }

    // Ambil ekstensi file asli
    $extension = pathinfo($arsip->file, PATHINFO_EXTENSION);

    // Nama file saat didownload
    $fileName = $arsip->nama_dokumen;

    // Tambahkan ekstensi jika belum ada
    if (!str_ends_with(
        strtolower($fileName),
        '.' . strtolower($extension)
    )) {
        $fileName .= '.' . $extension;
    }

    // Lokasi file
    $filePath = Storage::disk('public')->path($arsip->file);

    // Download file
    return response()->download(
        $filePath,
        $fileName
    );
}


    /**
     * LIHAT / PREVIEW FILE
     */
    public function view($id)
    {
        $arsip = Arsip::findOrFail($id);

        // Pastikan file ada
        if (!$arsip->file || !Storage::disk('public')->exists($arsip->file)) {
            abort(404, 'File arsip tidak ditemukan.');
        }

        // Ambil lokasi file
        $filePath = Storage::disk('public')->path($arsip->file);

        // Tampilkan file di browser
        return response()->file($filePath);
    }


    /**
     * HAPUS ARSIP
     */
    public function destroy($id)
    {
        $arsip = Arsip::findOrFail($id);

        // Hapus file dari storage
        if (
            $arsip->file &&
            Storage::disk('public')->exists($arsip->file)
        ) {
            Storage::disk('public')->delete($arsip->file);
        }

        // Hapus data dari database
        $arsip->delete();

        return redirect()
            ->route('arsip')
            ->with('success', 'Arsip berhasil dihapus.');
    }
}