<?php

namespace App\Providers;

use App\Models\PpatSuratKeluar;
use App\Models\PpatSuratMasuk;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale('id');
        View::composer(['layouts.app', 'dashboard.notaris', 'dashboard.index'], function ($view) {
            $isPpat = request()->is('ppat*') || request()->is('dashboard/ppat*');
            $items = collect();

            if ($isPpat) {
                if (Schema::hasTable('ppat_surat_masuks')) {
                    $items = $items->merge(PpatSuratMasuk::latest()->take(3)->get()->map(fn ($item) => [
                        'id' => 'ppat-surat-masuk-' . $item->id,
                        'text' => 'Surat masuk PPAT: ' . ($item->nama_pemohon ?: 'data baru'),
                        'time' => $item->created_at?->locale('id')->translatedFormat('d F Y') ?? '-', 'icon' => 'fa-inbox',
                        'url' => route('ppat.suratmasuk.index'),
                    ]));
                }
                if (Schema::hasTable('surat_keluars')) {
                    $items = $items->merge(PpatSuratKeluar::where('jenis', 'ppat')->latest()->take(3)->get()->map(fn ($item) => [
                        'id' => 'ppat-surat-keluar-' . $item->id,
                        'text' => 'Surat keluar PPAT: ' . ($item->nomor_surat ?: 'data baru'),
                        'time' => $item->created_at?->locale('id')->translatedFormat('d F Y') ?? '-', 'icon' => 'fa-file-export',
                        'url' => route('ppat.suratkeluar.index'),
                    ]));
                }
            } else {
                if (Schema::hasTable('surat_masuks')) {
                    $items = $items->merge(SuratMasuk::latest()->take(3)->get()->map(fn ($item) => [
                        'id' => 'notaris-surat-masuk-' . $item->id,
                        'text' => 'Surat masuk: ' . ($item->nama_pemohon ?: 'data baru'),
                        'time' => $item->created_at?->locale('id')->translatedFormat('d F Y') ?? '-', 'icon' => 'fa-inbox',
                        'url' => route('suratmasuk.index'),
                    ]));
                }
                if (Schema::hasTable('surat_keluars')) {
                    $items = $items->merge(SuratKeluar::where(function ($query) { $query->whereNull('jenis')->orWhere('jenis', '!=', 'ppat'); })->latest()->take(3)->get()->map(fn ($item) => [
                        'id' => 'notaris-surat-keluar-' . $item->id,
                        'text' => 'Surat keluar: ' . ($item->nomor_surat ?: 'data baru'),
                        'time' => $item->created_at?->locale('id')->translatedFormat('d F Y') ?? '-', 'icon' => 'fa-file-export',
                        'url' => route('suratkeluar.index'),
                    ]));
                }
            }

            $notifications = $items->sortByDesc(fn ($item) => $item['time'])->take(5)->values();
            $view->with('notifications', $notifications)->with('notificationCount', $notifications->count());
        });
    }
}
