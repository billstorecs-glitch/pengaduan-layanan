
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\FormOptionController;
use App\Http\Controllers\Admin\WebsiteContentController;
use App\Http\Controllers\Admin\WebsiteServiceController;

// Controller Pakta
use App\Http\Controllers\PaktaController;
use App\Http\Controllers\PaktaDashboardController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\WebsiteBannerController;

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA BPMSPH
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/layanan', function () {
    $services = \App\Models\WebsiteService::where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();

    $websiteContents = \App\Models\WebsiteContent::pluck('value', 'key');

    return view('layanan', compact('services', 'websiteContents'));
})->name('layanan');

Route::get('/kontak', [HomeController::class, 'contact'])->name('kontak');

/*
|--------------------------------------------------------------------------
| LOGIN ADMIN BPMSPH
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->name('admin.login');

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::get('/pakta/admin/login', fn () => redirect()->route('admin.login'))
    ->name('pakta.admin.login');

Route::middleware('guest')->group(function () {
    Route::post('/admin/login', [AuthController::class, 'login'])
        ->name('admin.login.post');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post');

    Route::post('/pakta/admin/login', [AuthController::class, 'login'])
        ->name('pakta.admin.login.post');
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
| ADMIN PENGADUAN DAN KEPALA BAGIAN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:super_admin,admin_pengaduan,kepala'])->group(function () {

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/admin/dashboard/stats', [DashboardController::class, 'stats'])
        ->name('admin.dashboard.stats');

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

    Route::get('/admin/logout', [AuthController::class, 'showLogoutConfirmation'])
        ->name('logout.confirm');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

/*
|--------------------------------------------------------------------------
| KELOLA PILIHAN FORM DAN AKUN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Halaman pengelolaan pilihan
    Route::get('/admin/form-options', [FormOptionController::class, 'index'])
        ->middleware('role:super_admin,admin_pengaduan,admin_pakta')
        ->name('admin.form-options.index');

    // Kategori Pengaduan: Super Admin dan Admin Pengaduan
    Route::middleware('role:super_admin,admin_pengaduan')->group(function () {

        Route::post('/admin/form-options/categories', [FormOptionController::class, 'storeCategory'])
            ->name('admin.form-options.categories.store');

        Route::get('/admin/form-options/categories/{formOption}/edit', [FormOptionController::class, 'editCategory'])
            ->name('admin.form-options.categories.edit');

        Route::put('/admin/form-options/categories/{formOption}', [FormOptionController::class, 'updateCategory'])
            ->name('admin.form-options.categories.update');

        Route::delete('/admin/form-options/categories/{formOption}', [FormOptionController::class, 'deleteCategory'])
            ->name('admin.form-options.categories.delete');
    });

    // Kepentingan Pakta: Super Admin dan Admin Pakta
    Route::middleware('role:super_admin,admin_pakta')->group(function () {

        Route::post('/admin/form-options/interests', [FormOptionController::class, 'storeInterest'])
            ->name('admin.form-options.interests.store');

        Route::get('/admin/form-options/interests/{formOption}/edit', [FormOptionController::class, 'editInterest'])
            ->name('admin.form-options.interests.edit');

        Route::put('/admin/form-options/interests/{formOption}', [FormOptionController::class, 'updateInterest'])
            ->name('admin.form-options.interests.update');

        Route::delete('/admin/form-options/interests/{formOption}', [FormOptionController::class, 'deleteInterest'])
            ->name('admin.form-options.interests.delete');
    });

    // Kelola akun pengguna: Khusus Super Admin
    Route::middleware('role:super_admin')->group(function () {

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

        // CMS Website: Khusus Super Admin
        Route::get('/admin/website/contents', [WebsiteContentController::class, 'index'])
            ->name('admin.website.contents.index');

        Route::put('/admin/website/contents', [WebsiteContentController::class, 'update'])
            ->name('admin.website.contents.update');

        Route::get('/admin/website/services', [WebsiteServiceController::class, 'index'])
            ->name('admin.website.services.index');

        Route::get('/admin/website/services/create', [WebsiteServiceController::class, 'create'])
            ->name('admin.website.services.create');

        Route::post('/admin/website/services', [WebsiteServiceController::class, 'store'])
            ->name('admin.website.services.store');

        Route::get('/admin/website/services/{websiteService}/edit', [WebsiteServiceController::class, 'edit'])
            ->name('admin.website.services.edit');

        Route::put('/admin/website/services/{websiteService}', [WebsiteServiceController::class, 'update'])
            ->name('admin.website.services.update');

        Route::delete('/admin/website/services/{websiteService}', [WebsiteServiceController::class, 'destroy'])
            ->name('admin.website.services.destroy');
            Route::get('/admin/website/banners', [WebsiteBannerController::class, 'index'])
    ->name('admin.website.banners.index');

Route::get('/admin/website/banners/create', [WebsiteBannerController::class, 'create'])
    ->name('admin.website.banners.create');

Route::post('/admin/website/banners', [WebsiteBannerController::class, 'store'])
    ->name('admin.website.banners.store');

Route::get('/admin/website/banners/{websiteBanner}/edit', [WebsiteBannerController::class, 'edit'])
    ->name('admin.website.banners.edit');

Route::put('/admin/website/banners/{websiteBanner}', [WebsiteBannerController::class, 'update'])
    ->name('admin.website.banners.update');

Route::delete('/admin/website/banners/{websiteBanner}', [WebsiteBannerController::class, 'destroy'])
    ->name('admin.website.banners.destroy');
    });
});

/*
|--------------------------------------------------------------------------
| ADMIN PAKTA - SUPER ADMIN DAN ADMIN PAKTA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:super_admin,admin_pakta'])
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
