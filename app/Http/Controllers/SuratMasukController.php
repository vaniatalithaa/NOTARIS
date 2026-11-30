<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use Illuminate\Http\Request;

class SuratMasukController extends Controller
{
    /**
     * Menampilkan daftar surat masuk
     */
    public function index()
    {
        $suratMasuks = SuratMasuk::latest()->paginate(10);

        return view('suratmasuk.index', compact('suratMasuks'));
    }


    /**
     * Menampilkan form tambah surat masuk
     */
    public function create()
    {
        return view('suratmasuk.create');
    }


    /**
     * Menyimpan surat masuk
     */
    public function store(Request $request)
    {
        // Bersihkan format Rupiah
        $request->merge([
            'dana_masuk' => $this->cleanRupiah(
                $request->input('dana_masuk')
            ),

            'dana_keluar' => $this->cleanRupiah(
                $request->input('dana_keluar')
            ),
        ]);

        // Validasi
        $data = $request->validate([
            'tanggal_berkas' => 'required|date',

            'nama_pemohon' => 'required|string|max:255',

            'data_berkas' => 'required|string|max:255',

            'diperoleh_dari' => 'nullable|string|max:255',

            'proses' => 'nullable|string|max:255',

            'dana_masuk' => 'nullable|numeric|min:0',

            'dana_keluar' => 'nullable|numeric|min:0',

            'keterangan' => 'nullable|string',
        ]);

        // Simpan data
        SuratMasuk::create($data);

        return redirect()
            ->route('suratmasuk.index')
            ->with('success', 'Surat masuk berhasil ditambahkan.');
    }


    /**
     * Menampilkan detail surat masuk
     */
    public function show(SuratMasuk $suratmasuk)
    {
        return view(
            'suratmasuk.show',
            compact('suratmasuk')
        );
    }


    /**
     * Menampilkan form edit
     */
    public function edit(SuratMasuk $suratmasuk)
    {
        return view(
            'suratmasuk.edit',
            compact('suratmasuk')
        );
    }


    /**
     * Memperbarui surat masuk
     */
    public function update(
        Request $request,
        SuratMasuk $suratmasuk
    ) {
        // Bersihkan format Rupiah
        $request->merge([
            'dana_masuk' => $this->cleanRupiah(
                $request->input('dana_masuk')
            ),

            'dana_keluar' => $this->cleanRupiah(
                $request->input('dana_keluar')
            ),
        ]);

        // Validasi
        $data = $request->validate([
            'tanggal_berkas' => 'required|date',

            'nama_pemohon' => 'required|string|max:255',

            'data_berkas' => 'required|string|max:255',

            'diperoleh_dari' => 'nullable|string|max:255',

            'proses' => 'nullable|string|max:255',

            'dana_masuk' => 'nullable|numeric|min:0',

            'dana_keluar' => 'nullable|numeric|min:0',

            'keterangan' => 'nullable|string',
        ]);

        // Update data
        $suratmasuk->update($data);

        return redirect()
            ->route('suratmasuk.index')
            ->with('success', 'Surat masuk berhasil diperbarui.');
    }


    /**
     * Menghapus surat masuk
     */
    public function destroy(SuratMasuk $suratmasuk)
    {
        $suratmasuk->delete();

        return redirect()
            ->route('suratmasuk.index')
            ->with('success', 'Surat masuk berhasil dihapus.');
    }


    /**
     * Membersihkan format Rupiah
     *
     * Contoh:
     * Rp 100.000 -> 100000
     * 100.000    -> 100000
     * kosong     -> null
     */
    private function cleanRupiah($value)
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        $value = preg_replace('/\D/', '', (string) $value);

        if ($value === '') {
            return null;
        }

        return $value;
    }
}