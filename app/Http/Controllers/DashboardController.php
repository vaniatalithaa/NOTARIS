<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use App\Models\Klien;
use App\Models\PpatArsip;
use App\Models\PpatKlien;
use App\Models\PpatSuratKeluar;
use App\Models\PpatSuratMasuk;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function notaris()
    {
        return view('dashboard.notaris', $this->notarisDashboardData());
    }

    public function notarisData()
    {
        return response()->json($this->notarisDashboardData());
    }

    public function ppat()
    {
        return view('dashboard.ppat', $this->ppatDashboardData());
    }

    public function ppatData()
    {
        return response()->json($this->ppatDashboardData());
    }

    private function notarisDashboardData(): array
    {
        $suratKeluar = SuratKeluar::where(function ($query) {
            $query->whereNull('jenis')->orWhere('jenis', '!=', 'ppat');
        });

        $stats = [
            ['key' => 'surat-masuk', 'label' => 'Surat Masuk', 'value' => SuratMasuk::count(), 'icon' => 'fa-inbox', 'route' => 'suratmasuk.index'],
            ['key' => 'surat-keluar', 'label' => 'Surat Keluar', 'value' => $suratKeluar->count(), 'icon' => 'fa-paper-plane', 'route' => 'suratkeluar.index'],
            ['key' => 'klien', 'label' => 'Data Klien', 'value' => Klien::count(), 'icon' => 'fa-users', 'route' => 'klien.index'],
            ['key' => 'arsip', 'label' => 'Arsip Dokumen', 'value' => Arsip::count(), 'icon' => 'fa-box-archive', 'route' => 'arsip'],
        ];

        $activities = collect()
            ->merge(SuratMasuk::latest()->take(3)->get()->map(fn ($item) => $this->activity('Surat masuk', $item->nama_pemohon, $item->created_at, 'fa-inbox', 'suratmasuk.index')))
            ->merge((clone $suratKeluar)->latest()->take(3)->get()->map(fn ($item) => $this->activity('Surat keluar', $item->nomor_surat, $item->created_at, 'fa-paper-plane', 'suratkeluar.index')))
            ->merge(Klien::latest()->take(3)->get()->map(fn ($item) => $this->activity('Klien baru', $item->nama, $item->created_at, 'fa-users', 'klien.index')))
            ->merge(Arsip::latest()->take(3)->get()->map(fn ($item) => $this->activity('Arsip baru', $item->nama_dokumen, $item->created_at, 'fa-box-archive', 'arsip')))
            ->sortByDesc('timestamp')->take(5)->values();

        return compact('stats', 'activities') + ['chart' => $this->dailyActivity([
            SuratMasuk::query(), $suratKeluar, Klien::query(), Arsip::query(),
        ])];
    }

    private function ppatDashboardData(): array
    {
        $stats = [
            ['key' => 'surat-masuk', 'label' => 'Surat Masuk', 'value' => PpatSuratMasuk::count(), 'icon' => 'fa-inbox', 'route' => 'ppat.suratmasuk.index'],
            ['key' => 'surat-keluar', 'label' => 'Surat Keluar', 'value' => PpatSuratKeluar::where('jenis', 'ppat')->count(), 'icon' => 'fa-file-export', 'route' => 'ppat.suratkeluar.index'],
            ['key' => 'klien', 'label' => 'Data Klien', 'value' => PpatKlien::count(), 'icon' => 'fa-users', 'route' => 'ppat.klien.index'],
            ['key' => 'arsip', 'label' => 'Arsip Dokumen', 'value' => PpatArsip::count(), 'icon' => 'fa-box-archive', 'route' => 'ppat.arsip.index'],
        ];

        $activities = collect()
            ->merge(PpatSuratMasuk::latest()->take(3)->get()->map(fn ($item) => $this->activity('Surat masuk PPAT', $item->nama_pemohon, $item->created_at, 'fa-inbox', 'ppat.suratmasuk.index')))
            ->merge(PpatSuratKeluar::where('jenis', 'ppat')->latest()->take(3)->get()->map(fn ($item) => $this->activity('Surat keluar PPAT', $item->nomor_surat, $item->created_at, 'fa-file-export', 'ppat.suratkeluar.index')))
            ->merge(PpatKlien::latest()->take(3)->get()->map(fn ($item) => $this->activity('Klien PPAT baru', $item->nama, $item->created_at, 'fa-users', 'ppat.klien.index')))
            ->merge(PpatArsip::latest()->take(3)->get()->map(fn ($item) => $this->activity('Arsip PPAT baru', $item->nama_dokumen, $item->created_at, 'fa-box-archive', 'ppat.arsip.index')))
            ->sortByDesc('timestamp')->take(5)->values();

        return compact('stats', 'activities') + ['chart' => $this->dailyActivity([
            PpatSuratMasuk::query(), PpatSuratKeluar::where('jenis', 'ppat'), PpatKlien::query(), PpatArsip::query(),
        ])];
    }

    private function activity(string $title, ?string $detail, $createdAt, string $icon, string $route): array
    {
        return ['title' => $title, 'detail' => $detail ?: 'Data baru', 'time' => $createdAt?->locale('id')->translatedFormat('d F Y') ?? '-', 'timestamp' => optional($createdAt)->timestamp ?? 0, 'icon' => $icon, 'route' => $route, 'url' => route($route)];
    }

    private function dailyActivity(array $queries): array
    {
        $start = now()->startOfDay()->subDays(6);
        $end = now()->endOfDay();
        $items = collect();

        foreach ($queries as $query) {
            $items = $items->merge($query->whereBetween('created_at', [$start, $end])->get(['created_at']));
        }

        return collect(range(0, 6))->map(function ($offset) use ($start, $items) {
            $day = (clone $start)->addDays($offset);
            return [
                'label' => $day->locale('id')->translatedFormat('D'),
                'value' => $items->filter(fn ($item) => $item->created_at && Carbon::parse($item->created_at)->isSameDay($day))->count(),
            ];
        })->all();
    }
}
