
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ArticlePublicController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CompanyPublicController;
use App\Http\Controllers\GalleryPublicController;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\ReportController;

use App\Http\Controllers\User\AuthController as UserAuthController;

// ==============================
// HALAMAN PUBLIK
// ==============================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/artikel', [ArticlePublicController::class, 'index'])
    ->name('articles.index');

Route::get('/artikel/{slug}', [ArticlePublicController::class, 'show'])
    ->name('articles.show');

Route::get('/layanan', [CatalogController::class, 'services'])
    ->name('catalog.services');

Route::get('/produk', [CatalogController::class, 'products'])
    ->name('catalog.products');

Route::get('/produk/{id}', [CatalogController::class, 'show'])
    ->name('catalog.products.show');

Route::get('/galeri', [GalleryPublicController::class, 'index'])
    ->name('galleries.public.index');

Route::get('/tentang-kami', [CompanyPublicController::class, 'about'])
    ->name('company.about');

Route::get('/kontak', [CompanyPublicController::class, 'contact'])
    ->name('company.contact');


// ==============================
// LOGIN ADMIN
// ==============================

Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('login.process');


// ==============================
// LOGIN USER
// ==============================

Route::get('/user/login', [UserAuthController::class, 'showLogin'])
    ->name('user.login');

Route::post('/user/login', [UserAuthController::class, 'login'])
    ->name('user.login.process');

Route::post('/user/logout', [UserAuthController::class, 'logout'])
    ->name('user.logout');


// ==============================
// HALAMAN ADMIN
// ==============================

Route::middleware('admin')->prefix('admin')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    // Manajemen Pengguna
    Route::get('/users', [UserManagementController::class, 'index'])
        ->name('admin.users.index');

    Route::get('/users/data', [UserManagementController::class, 'data'])
        ->name('admin.users.data');

    Route::post('/users/data', [UserManagementController::class, 'store'])
        ->name('admin.users.store');

    Route::put('/users/data/{id}', [UserManagementController::class, 'update'])
        ->name('admin.users.update');

    Route::delete('/users/data/{id}', [UserManagementController::class, 'destroy'])
        ->name('admin.users.destroy');

    // Manajemen Administrator
    Route::get('/users/admins/data', [UserManagementController::class, 'adminData'])
        ->name('admin.users.admins.data');

    Route::post('/users/admins/data', [UserManagementController::class, 'adminStore'])
        ->name('admin.users.admins.store');

    Route::put('/users/admins/data/{id}', [UserManagementController::class, 'adminUpdate'])
        ->name('admin.users.admins.update');

    Route::delete('/users/admins/data/{id}', [UserManagementController::class, 'adminDestroy'])
        ->name('admin.users.admins.destroy');

    // Artikel
    Route::resource('articles', ArticleController::class)
        ->names('admin.articles');

    // Layanan
    Route::resource('services', ServiceController::class)
        ->names('admin.services');

    // Produk
    Route::resource('products', ProductController::class)
        ->names('admin.products');

    // Galeri
    Route::get('/galleries', [GalleryController::class, 'index'])
        ->name('admin.galleries.index');

    Route::get('/galleries/create', [GalleryController::class, 'create'])
        ->name('admin.galleries.create');

    Route::post('/galleries', [GalleryController::class, 'store'])
        ->name('admin.galleries.store');

    Route::get('/galleries/{id}/edit', [GalleryController::class, 'edit'])
        ->name('admin.galleries.edit');

    Route::put('/galleries/{id}', [GalleryController::class, 'update'])
        ->name('admin.galleries.update');

    Route::delete('/galleries/{id}', [GalleryController::class, 'destroy'])
        ->name('admin.galleries.destroy');

    // Profil Perusahaan
    Route::get('/profile', [CompanyProfileController::class, 'edit'])
        ->name('admin.profile.edit');

    Route::put('/profile', [CompanyProfileController::class, 'update'])
        ->name('admin.profile.update');

    // Laporan
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('admin.reports.index');

    Route::get('/reports/pdf/{type?}', [ReportController::class, 'pdf'])
        ->name('admin.reports.pdf');

    // Logout Admin
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
