<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\SpkController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\KuesionerController;
use App\Http\Controllers\TrackController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\TrackPageView;

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::middleware(TrackPageView::class)->group(function () {
    Route::get('/', [HomeController::class, 'beranda'])->name('beranda');
    Route::get('/layanan', [HomeController::class, 'layanan'])->name('layanan');
    Route::get('/produk', [HomeController::class, 'produk'])->name('produk');
    Route::get('/tentang-kami', [HomeController::class, 'tentang'])->name('tentang');
    Route::get('/kontak', [HomeController::class, 'kontak'])->name('kontak');
});
Route::post('/kirim-pesan', [HomeController::class, 'simpanKontak'])->name('kirim.pesan');
Route::post('/track', [TrackController::class, 'store'])->middleware('throttle:60,1')->name('track.event');

// [DINONAKTIFKAN] Login/Register/Logout pelanggan tidak lagi diperlukan (kuesioner dihilangkan)
// Route::post('/register-pelanggan', [CustomerAuthController::class, 'register'])->name('customer.register.submit');
// Route::post('/login-pelanggan', [CustomerAuthController::class, 'login'])->name('customer.login.submit');
// Route::post('/logout-pelanggan', [CustomerAuthController::class, 'logout'])->name('customer.logout');

// [DINONAKTIFKAN] Area dashboard kustomer, konsultasi berbasis login, dan survei kuesioner
// Route::middleware('auth:pelanggan')->group(function () {
//     Route::get('/dashboard-kustomer', [CustomerDashboardController::class, 'index'])->name('customer.dashboard');
//     
//     Route::get('/konsultasi', [CustomerDashboardController::class, 'konsultasi'])->name('customer.konsultasi');
//     Route::post('/konsultasi', [CustomerDashboardController::class, 'simpanKonsultasi'])->name('customer.konsultasi.submit');
//     
//     Route::post('/dashboard-kustomer/survei', [CustomerDashboardController::class, 'simpanSurvei'])->name('customer.survei.submit');
// });

Route::prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'login'])->name('admin.login');
    Route::post('/authenticate', [AdminController::class, 'authenticate'])->name('admin.authenticate');
    Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    
    Route::get('/pelanggan', [PelangganController::class, 'pelanggan'])->name('admin.pelanggan');
    Route::delete('/pelanggan/{id}', [PelangganController::class, 'destroy'])->name('admin.pelanggan.destroy');
    
    // [DINONAKTIFKAN] Modul Kuesioner dihilangkan
    // Route::get('/kuesioner', [KuesionerController::class, 'index'])->name('admin.kuesioner');
    // Route::delete('/kuesioner/{id}', [KuesionerController::class, 'destroy'])->name('admin.kuesioner.destroy');

    Route::get('/konsultasi', [App\Http\Controllers\KonsultasiAdminController::class, 'index'])->name('admin.konsultasi');
    Route::put('/konsultasi/{id}/balas', [App\Http\Controllers\KonsultasiAdminController::class, 'balas'])->name('admin.konsultasi.balas');
    Route::delete('/konsultasi/{id}', [App\Http\Controllers\KonsultasiAdminController::class, 'destroy'])->name('admin.konsultasi.destroy');

    Route::get('/kontak', [KontakController::class, 'kontak'])->name('admin.kontak');
    Route::patch('/kontak/{id}/status', [KontakController::class, 'updateStatus'])->name('admin.kontak.status');
    Route::delete('/kontak/{id}', [KontakController::class, 'destroy'])->name('admin.kontak.destroy');
    
    Route::get('/layanan', [LayananController::class, 'layanan'])->name('admin.layanan');
    Route::post('/layanan', [LayananController::class, 'store'])->name('admin.layanan.store');
    Route::put('/layanan/{id}', [LayananController::class, 'update'])->name('admin.layanan.update');
    Route::delete('/layanan/{id}', [LayananController::class, 'destroy'])->name('admin.layanan.destroy');
    
    Route::get('/produk', [ProdukController::class, 'produk'])->name('admin.produk');
    Route::post('/produk', [ProdukController::class, 'store'])->name('admin.produk.store');
    Route::put('/produk/{id}', [ProdukController::class, 'update'])->name('admin.produk.update');
    Route::patch('/produk/{id}/unggulan', [ProdukController::class, 'toggleUnggulan'])->name('admin.produk.unggulan');
    Route::post('/kategori', [ProdukController::class, 'storeKategori'])->name('admin.kategori.store');
    Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])->name('admin.produk.destroy'); 
    
    // [DINONAKTIFKAN] Algoritma K-Means & AHP dihilangkan
    // Route::get('/kmeans', [SpkController::class, 'kmeans'])->name('admin.kmeans');
    // Route::post('/kmeans/hitung', [SpkController::class, 'hitungKmeans'])->name('admin.kmeans.hitung');
    // Route::get('/ahp', [SpkController::class, 'ahp'])->name('admin.ahp');
    // Route::post('/ahp/hitung', [SpkController::class, 'hitungAhp'])->name('admin.ahp.hitung');
});