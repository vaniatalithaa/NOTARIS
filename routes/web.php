<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\KlienController;
use App\Http\Controllers\ArsipController;
use App\Http\Controllers\LaporanController;

use App\Http\Controllers\PpatSuratMasukController;
use App\Http\Controllers\PpatSuratKeluarController;
use App\Http\Controllers\PpatKlienController;
use App\Http\Controllers\PpatArsipController;
use App\Http\Controllers\PpatLaporanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AccountController;


/*
|--------------------------------------------------------------------------
| HALAMAN LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('auth.login');
})->name('login');

Route::post('/login', [AdminAuthController::class, 'login'])->name('login.attempt');

Route::middleware('auth')->group(function () {

Route::get('/akun', [AccountController::class, 'index'])->name('accounts.index');
Route::post('/akun', [AccountController::class, 'store'])->name('accounts.store');


/*
|--------------------------------------------------------------------------
| DASHBOARD UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard.index');
})->name('dashboard');


/*
|--------------------------------------------------------------------------
| DASHBOARD PPAT
|--------------------------------------------------------------------------
*/

Route::get('/dashboard/ppat', [DashboardController::class, 'ppat'])->name('dashboard.ppat');
Route::get('/dashboard/ppat/data', [DashboardController::class, 'ppatData'])->name('dashboard.ppat.data');


/*
|--------------------------------------------------------------------------
| DASHBOARD NOTARIS
|--------------------------------------------------------------------------
*/

Route::get('/dashboard/notaris', [DashboardController::class, 'notaris'])->name('dashboard.notaris');
Route::get('/dashboard/notaris/data', [DashboardController::class, 'notarisData'])->name('dashboard.notaris.data');

// Halaman alur disposisi lama tetap dapat dibuka tanpa route error.
Route::view('/disposisi', 'disposisi.index')->name('disposisi');


/*
|--------------------------------------------------------------------------
| MENU PPAT
|--------------------------------------------------------------------------
*/

Route::prefix('ppat')
    ->name('ppat.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DATA KLIEN PPAT
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'klien',
            PpatKlienController::class
        );


        /*
        |--------------------------------------------------------------------------
        | PPAT SURAT MASUK
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'suratmasuk',
            PpatSuratMasukController::class
        );


        /*
        |--------------------------------------------------------------------------
        | PPAT SURAT KELUAR
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'suratkeluar',
            PpatSuratKeluarController::class
        );

    });


/*
|--------------------------------------------------------------------------
| ARSIP PPAT
|--------------------------------------------------------------------------
*/

Route::resource(
    'dashboard/ppat/arsip',
    PpatArsipController::class
)->names([
    'index'   => 'ppat.arsip.index',
    'create'  => 'ppat.arsip.create',
    'store'   => 'ppat.arsip.store',
    'show'    => 'ppat.arsip.show',
    'edit'    => 'ppat.arsip.edit',
    'update'  => 'ppat.arsip.update',
    'destroy' => 'ppat.arsip.destroy',
]);



/*
|--------------------------------------------------------------------------
| LAPORAN PPAT
|--------------------------------------------------------------------------
*/

Route::get(
    '/dashboard/ppat/laporan',
    [PpatLaporanController::class, 'index']
)->name('ppat.laporan.index');

Route::post(
    '/dashboard/ppat/laporan/generate',
    [PpatLaporanController::class, 'generate']
)->name('ppat.laporan.generate');


/*
|--------------------------------------------------------------------------
| SURAT MASUK NOTARIS
|--------------------------------------------------------------------------
*/

Route::resource(
    'suratmasuk',
    SuratMasukController::class
);


/*
|--------------------------------------------------------------------------
| SURAT KELUAR NOTARIS
|--------------------------------------------------------------------------
*/

// HALAMAN DAFTAR SURAT KELUAR
Route::get(
    '/suratkeluar',
    [SuratKeluarController::class, 'index']
)->name('suratkeluar.index');


// HALAMAN TAMBAH SURAT KELUAR
Route::get(
    '/suratkeluar/create',
    [SuratKeluarController::class, 'create']
)->name('suratkeluar.create');


// SIMPAN SURAT KELUAR
Route::post(
    '/suratkeluar',
    [SuratKeluarController::class, 'store']
)->name('suratkeluar.store');


// LIHAT DETAIL SURAT KELUAR
Route::get(
    '/suratkeluar/{id}',
    [SuratKeluarController::class, 'show']
)->name('suratkeluar.show');


// EDIT SURAT KELUAR
Route::get(
    '/suratkeluar/{id}/edit',
    [SuratKeluarController::class, 'edit']
)->name('suratkeluar.edit');


// UPDATE SURAT KELUAR
Route::put(
    '/suratkeluar/{id}',
    [SuratKeluarController::class, 'update']
)->name('suratkeluar.update');


// HAPUS SURAT KELUAR
Route::delete(
    '/suratkeluar/{id}',
    [SuratKeluarController::class, 'destroy']
)->name('suratkeluar.destroy');


/*
|--------------------------------------------------------------------------
| DATA KLIEN NOTARIS
|--------------------------------------------------------------------------
*/

Route::resource(
    'klien',
    KlienController::class
);


/*
|--------------------------------------------------------------------------
| ARSIP NOTARIS
|--------------------------------------------------------------------------
*/

Route::get(
    '/arsip',
    [ArsipController::class, 'index']
)->name('arsip');


Route::get(
    '/arsip/create',
    [ArsipController::class, 'create']
)->name('arsip.create');


Route::post(
    '/arsip',
    [ArsipController::class, 'store']
)->name('arsip.store');


Route::get(
    '/arsip/{id}/download',
    [ArsipController::class, 'download']
)->name('arsip.download');


Route::get(
    '/arsip/{id}/view',
    [ArsipController::class, 'view']
)->name('arsip.view');


Route::delete(
    '/arsip/{id}',
    [ArsipController::class, 'destroy']
)->name('arsip.destroy');


/*
|--------------------------------------------------------------------------
| LAPORAN
|--------------------------------------------------------------------------
*/

Route::get(
    '/laporan',
    [LaporanController::class, 'index']
)->name('laporan');


Route::post(
    '/laporan/generate',
    [LaporanController::class, 'generate']
)->name('laporan.generate');

Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
});
