<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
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
