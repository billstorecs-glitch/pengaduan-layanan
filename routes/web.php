<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\UserController;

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

    Route::get('/admin/pengaduan/export/excel',
        [PengaduanController::class, 'exportExcel'])
        ->name('admin.pengaduan.export-excel');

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
| TERUSKAN PENGADUAN KE KEPALA BAGIAN
|--------------------------------------------------------------------------
*/

Route::put('/admin/pengaduan/{pengaduan}/teruskan',
    [PengaduanController::class, 'teruskan'])
    ->name('admin.pengaduan.teruskan');

    Route::post('/admin/pengaduan/{pengaduan}/jawab',
    [PengaduanController::class, 'jawab'])
    ->name('admin.pengaduan.jawab');
    /*
    /*
|--------------------------------------------------------------------------
| Download PDF
|--------------------------------------------------------------------------
*/

Route::get('/admin/pengaduan/{pengaduan}/pdf',
    [PengaduanController::class, 'downloadPdf'])
    ->name('admin.pengaduan.pdf');

Route::get('/admin/pengaduan/{pengaduan}/pdf-jawaban',
    [PengaduanController::class, 'downloadJawabanPdf'])
    ->name('admin.pengaduan.pdf-jawaban');

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    Route::post('/logout',
        [AuthController::class,'logout'])
        ->name('logout');


    /*
    |--------------------------------------------------------------------------
    | KELOLA AKUN KEPALA BAGIAN
    |--------------------------------------------------------------------------
    */

Route::get('/admin/users',
    [UserController::class, 'index'])
    ->name('admin.users.index');

Route::get('/admin/users/create',
    [UserController::class, 'create'])
    ->name('admin.users.create');

Route::post('/admin/users',
    [UserController::class, 'store'])
    ->name('admin.users.store');

Route::get('/admin/users/{user}/edit',
    [UserController::class, 'edit'])
    ->name('admin.users.edit');

Route::put('/admin/users/{user}',
    [UserController::class, 'update'])
    ->name('admin.users.update');

Route::delete('/admin/users/{user}',
    [UserController::class, 'destroy'])
    ->name('admin.users.destroy');
});