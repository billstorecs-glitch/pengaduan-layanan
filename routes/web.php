<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| HALAMAN USER
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::view('/layanan', 'layanan')->name('layanan');

Route::view('/kontak', 'kontak')->name('kontak');

/*
|--------------------------------------------------------------------------
| LOGIN ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login',
        [AuthController::class,'showLogin'])
        ->name('login');

    Route::post('/login',
        [AuthController::class,'login'])
        ->name('login.post');

});

/*
|--------------------------------------------------------------------------
| FORM PENGADUAN
|--------------------------------------------------------------------------
*/

Route::get('/pengaduan',
    [PengaduanController::class,'index'])
    ->name('pengaduan.index');

Route::post('/pengaduan',
    [PengaduanController::class,'store'])
    ->name('pengaduan.store');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/dashboard',
        [DashboardController::class,'index'])
        ->name('admin.dashboard');

    /*
    |--------------------------------------------------------------------------
    | Data Pengaduan
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/pengaduan',
        [PengaduanController::class,'adminIndex'])
        ->name('admin.pengaduan.index');

    /*
    |--------------------------------------------------------------------------
    | Detail
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/pengaduan/{pengaduan}',
        [PengaduanController::class,'show'])
        ->name('admin.pengaduan.show');

    /*
    |--------------------------------------------------------------------------
    | Update Status
    |--------------------------------------------------------------------------
    */

    Route::put('/admin/pengaduan/{pengaduan}',
        [PengaduanController::class,'updateStatus'])
        ->name('admin.pengaduan.update');

    /*
    |--------------------------------------------------------------------------
    | Download PDF
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/pengaduan/{pengaduan}/pdf',
        [PengaduanController::class,'downloadPdf'])
        ->name('admin.pengaduan.pdf');

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    Route::post('/logout',
        [AuthController::class,'logout'])
        ->name('logout');

});