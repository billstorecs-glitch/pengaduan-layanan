<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\UserController;

// Controller Pakta
use App\Http\Controllers\PaktaController;
use App\Http\Controllers\PaktaDashboardController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA BPMSPH
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::view('/layanan', 'layanan')->name('layanan');

Route::view('/kontak', 'kontak')->name('kontak');

/*
|--------------------------------------------------------------------------
| LOGIN ADMIN PENGADUAN
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post');
});

/*
|--------------------------------------------------------------------------
| FORM PENGADUAN
|--------------------------------------------------------------------------
*/

Route::get('/pengaduan', [PengaduanController::class, 'index'])
    ->name('pengaduan.index');

Route::post('/pengaduan', [PengaduanController::class, 'store'])
    ->name('pengaduan.store');

/*
|--------------------------------------------------------------------------
| MODUL PAKTA INTEGRITAS - HALAMAN PUBLIK
|--------------------------------------------------------------------------
*/

Route::get('/pakta', [PaktaController::class, 'index'])
    ->middleware(\App\Http\Middleware\TrackPengunjung::class)
    ->name('pakta.form');

Route::post('/pakta', [PaktaController::class, 'store'])
    ->name('pakta.store');

Route::get('/pakta/dashboard', [PaktaDashboardController::class, 'index'])
    ->name('pakta.dashboard');

Route::get('/pakta/dashboard/stats', [PaktaDashboardController::class, 'stats'])
    ->name('pakta.dashboard.stats');

Route::get('/bukti-pakta/{pakta}', [PaktaController::class, 'publicPdf'])
    ->middleware('signed:relative')
    ->name('pakta.public.pdf');

/*
|--------------------------------------------------------------------------
| LOGIN ADMIN PAKTA
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/pakta/admin/login', [AdminAuthController::class, 'showLogin'])
        ->name('pakta.admin.login');

    Route::post('/pakta/admin/login', [AdminAuthController::class, 'login'])
        ->name('pakta.admin.login.post');
});

/*
|--------------------------------------------------------------------------
| ADMIN PENGADUAN DAN KEPALA BAGIAN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,kepala'])->group(function () {

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/admin/pengaduan', [PengaduanController::class, 'adminIndex'])
        ->name('admin.pengaduan.index');

    Route::get('/admin/pengaduan/export/excel', [PengaduanController::class, 'exportExcel'])
        ->name('admin.pengaduan.export-excel');

    Route::get('/admin/pengaduan/{pengaduan}', [PengaduanController::class, 'show'])
        ->name('admin.pengaduan.show');

    Route::put('/admin/pengaduan/{pengaduan}/teruskan', [PengaduanController::class, 'teruskan'])
        ->name('admin.pengaduan.teruskan');

    Route::post('/admin/pengaduan/{pengaduan}/jawab', [PengaduanController::class, 'jawab'])
        ->name('admin.pengaduan.jawab');

    Route::get('/admin/pengaduan/{pengaduan}/pdf', [PengaduanController::class, 'downloadPdf'])
        ->name('admin.pengaduan.pdf');

    Route::get('/admin/pengaduan/{pengaduan}/pdf-jawaban', [PengaduanController::class, 'downloadJawabanPdf'])
        ->name('admin.pengaduan.pdf-jawaban');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    /*
    |--------------------------------------------------------------------------
    | KELOLA AKUN KEPALA BAGIAN - KHUSUS ADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/users', [UserController::class, 'index'])
            ->name('admin.users.index');

        Route::get('/admin/users/create', [UserController::class, 'create'])
            ->name('admin.users.create');

        Route::post('/admin/users', [UserController::class, 'store'])
            ->name('admin.users.store');

        Route::get('/admin/users/{user}/edit', [UserController::class, 'edit'])
            ->name('admin.users.edit');

        Route::put('/admin/users/{user}', [UserController::class, 'update'])
            ->name('admin.users.update');

        Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])
            ->name('admin.users.destroy');
    });
});

/*
|--------------------------------------------------------------------------
| ADMIN PAKTA - KHUSUS ROLE ADMIN_PAKTA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin_pakta'])
    ->prefix('pakta/admin')
    ->name('pakta.admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/dashboard/stats', [AdminDashboardController::class, 'stats'])
            ->name('dashboard.stats');

        Route::get('/pengisi-pakta', [AdminDashboardController::class, 'pengisiPakta'])
            ->name('pengisi-pakta');

        Route::get('/pakta/{pakta}/penilaian', [AdminDashboardController::class, 'formPenilaian'])
            ->name('pakta.penilaian');

        Route::post('/pakta/{pakta}/penilaian', [AdminDashboardController::class, 'storePenilaian'])
            ->name('pakta.penilaian.store');

        Route::get('/penilaian/{penilaian}/download', [AdminDashboardController::class, 'downloadPenilaian'])
            ->name('penilaian.download');

        Route::get('/penilaian/{penilaian}/view', [AdminDashboardController::class, 'viewPenilaian'])
            ->name('penilaian.view');

        Route::get('/pakta/{pakta}/download', [PaktaController::class, 'download'])
            ->name('pakta.download');

        Route::get('/pakta/{pakta}/view', [PaktaController::class, 'view'])
            ->name('pakta.view');

        Route::get('/logout', [AdminAuthController::class, 'showLogout'])
            ->name('logout.confirm');

        Route::post('/logout', [AdminAuthController::class, 'logout'])
            ->name('logout');
    });
