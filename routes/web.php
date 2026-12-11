<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KwarranController;
use App\Http\Controllers\SatuDataController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Public landing page dijadikan default ('/') sesuai permintaan user.
| Fitur login bersifat opsional dengan proteksi penuh SQL Injection.
|
*/

// Public Default Landing Page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Public Data Endpoints
Route::get('/api/kwarrans', [HomeController::class, 'getKwarrans'])->name('api.kwarrans');
Route::get('/api/refresh-captcha', [HomeController::class, 'refreshCaptcha'])->name('api.refresh-captcha');
Route::get('/export/csv', [HomeController::class, 'exportCsv'])->name('export.csv');

// Portal e-Pusda Auth & Dashboard (Dedicated Login Page)
Route::get('/portal/login', [AuthController::class, 'showLoginForm'])->name('portal.login.form');
Route::post('/portal/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('portal.login');
Route::post('/portal/logout', [AuthController::class, 'logout'])->name('portal.logout');
Route::get('/portal/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

// Admin Kwarcab Interactive API Endpoints (Protected)
Route::middleware('auth')->prefix('portal/api/admin')->name('admin.api.')->group(function () {
    Route::get('/overview', [AdminController::class, 'getOverview'])->name('overview');
    Route::get('/kels', [AdminController::class, 'getKels'])->name('kels.index');

    Route::get('/kwartirs', [AdminController::class, 'getKwartirs'])->name('kwartirs.index');
    Route::post('/kwartirs', [AdminController::class, 'storeKwartir'])->name('kwartirs.store');
    Route::match(['put', 'post'], '/kwartirs/{id}', [AdminController::class, 'updateKwartir'])->name('kwartirs.update');
    Route::delete('/kwartirs/{id}', [AdminController::class, 'deleteKwartir'])->name('kwartirs.destroy');

    Route::get('/pengurus-kwartir', [AdminController::class, 'getPengurusKwartir'])->name('pengurus-kwartir.index');
    Route::post('/pengurus-kwartir', [AdminController::class, 'storePengurusKwartir'])->name('pengurus-kwartir.store');
    Route::match(['put', 'post'], '/pengurus-kwartir/{id}', [AdminController::class, 'updatePengurusKwartir'])->name('pengurus-kwartir.update');
    Route::delete('/pengurus-kwartir/{id}', [AdminController::class, 'deletePengurusKwartir'])->name('pengurus-kwartir.destroy');

    Route::get('/gudeps', [AdminController::class, 'getGudeps'])->name('gudeps.index');
    Route::post('/gudeps', [AdminController::class, 'storeGudep'])->name('gudeps.store');
    Route::match(['put', 'post'], '/gudeps/{id}', [AdminController::class, 'updateGudep'])->name('gudeps.update');
    Route::delete('/gudeps/{id}', [AdminController::class, 'deleteGudep'])->name('gudeps.destroy');

    Route::get('/pengurus-gudep', [AdminController::class, 'getPengurusGudep'])->name('pengurus-gudep.index');
    Route::post('/pengurus-gudep', [AdminController::class, 'storePengurusGudep'])->name('pengurus-gudep.store');
    Route::match(['put', 'post'], '/pengurus-gudep/{id}', [AdminController::class, 'updatePengurusGudep'])->name('pengurus-gudep.update');
    Route::delete('/pengurus-gudep/{id}', [AdminController::class, 'deletePengurusGudep'])->name('pengurus-gudep.destroy');

    Route::get('/anggota', [AdminController::class, 'getAnggota'])->name('anggota.index');
    Route::get('/anggota/template', [AdminController::class, 'downloadAnggotaTemplate'])->name('anggota.template');
    Route::post('/anggota/import', [AdminController::class, 'importAnggota'])->name('anggota.import');
    Route::post('/anggota', [AdminController::class, 'storeAnggota'])->name('anggota.store');
    Route::put('/anggota/{id}', [AdminController::class, 'updateAnggota'])->name('anggota.update');
    Route::delete('/anggota/{id}', [AdminController::class, 'deleteAnggota'])->name('anggota.destroy');
});

// Admin Kwarran Interactive API Endpoints (Protected & Scoped to Logged-in Kwarran)
Route::middleware('auth')->prefix('portal/api/kwarran')->name('kwarran.api.')->group(function () {
    Route::get('/anggota-options', [KwarranController::class, 'getAnggotaOptions'])->name('anggota-options');

    Route::post('/kwartir', [KwarranController::class, 'storeKwartir'])->name('kwartir.store');
    Route::match(['put', 'post'], '/kwartir/{id?}', [KwarranController::class, 'updateKwartir'])->name('kwartir.update');
    Route::delete('/kwartir/{id}', [KwarranController::class, 'deleteKwartir'])->name('kwartir.destroy');

    Route::get('/gudeps', [KwarranController::class, 'getGudeps'])->name('gudeps.index');
    Route::post('/gudeps', [KwarranController::class, 'storeGudep'])->name('gudeps.store');
    Route::match(['put', 'post'], '/gudeps/{id}', [KwarranController::class, 'updateGudep'])->name('gudeps.update');
    Route::delete('/gudeps/{id}', [KwarranController::class, 'deleteGudep'])->name('gudeps.destroy');

    Route::get('/pengurus-kwartir', [KwarranController::class, 'getPengurusKwartir'])->name('pengurus-kwartir.index');
    Route::post('/pengurus-kwartir', [KwarranController::class, 'storePengurusKwartir'])->name('pengurus-kwartir.store');
    Route::match(['put', 'post'], '/pengurus-kwartir/{id}', [KwarranController::class, 'updatePengurusKwartir'])->name('pengurus-kwartir.update');
    Route::delete('/pengurus-kwartir/{id}', [KwarranController::class, 'deletePengurusKwartir'])->name('pengurus-kwartir.destroy');

    Route::get('/pengurus-gudep', [KwarranController::class, 'getPengurusGudep'])->name('pengurus-gudep.index');
    Route::post('/pengurus-gudep', [KwarranController::class, 'storePengurusGudep'])->name('pengurus-gudep.store');
    Route::match(['put', 'post'], '/pengurus-gudep/{id}', [KwarranController::class, 'updatePengurusGudep'])->name('pengurus-gudep.update');
    Route::delete('/pengurus-gudep/{id}', [KwarranController::class, 'deletePengurusGudep'])->name('pengurus-gudep.destroy');

    Route::get('/anggota', [KwarranController::class, 'getAnggota'])->name('anggota.index');
    Route::post('/anggota', [KwarranController::class, 'storeAnggota'])->name('anggota.store');
    Route::put('/anggota/{id}', [KwarranController::class, 'updateAnggota'])->name('anggota.update');
    Route::delete('/anggota/{id}', [KwarranController::class, 'deleteAnggota'])->name('anggota.destroy');
});

// Portal Satu Data Profile Page & API Endpoints (Protected)
Route::middleware('auth')->get('/portal/kwartir/{instansiId}', [SatuDataController::class, 'showInstansi'])
    ->whereNumber('instansiId')
    ->name('satudata.instansi.show');

Route::middleware('auth')->prefix('portal/api/satudata')->name('satudata.api.')->group(function () {
    Route::get('/instansi/{id}', [SatuDataController::class, 'getInstansiProfile'])->name('instansi');
    Route::get('/gudep/{id}', [SatuDataController::class, 'getGudepProfile'])->name('gudep');
});

// Fallback Storage & Media File Serving (aman untuk shared hosting tanpa symlink public/storage)
$servePublicMedia = function (string $path) {
    $cleanPath = ltrim(str_replace(['..', '\\'], ['', '/'], $path), '/');
    if ($cleanPath === '') {
        abort(404);
    }

    $candidates = [
        storage_path('app/public/'.$cleanPath),
        public_path($cleanPath),
    ];
    if (str_starts_with($cleanPath, 'upl/')) {
        $candidates[] = base_path($cleanPath);
    }

    foreach ($candidates as $filePath) {
        if (is_file($filePath)) {
            return response()->file($filePath);
        }
    }

    abort(404);
};

Route::get('/media/{path}', $servePublicMedia)->where('path', '.*')->name('media.serve');
Route::get('/storage/{path}', $servePublicMedia)->where('path', '.*')->name('storage.fallback');

// Fallback: semua URL tidak dikenal diarahkan ke landing page default
Route::fallback(function () {
    return redirect()->route('home');
});
