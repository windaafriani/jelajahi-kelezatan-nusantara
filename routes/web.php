
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\GaleriController as AdminGaleriController;
use App\Http\Controllers\Admin\TentangController as AdminTentangController;
use App\Http\Controllers\Admin\KontakController as AdminKontakController;
use App\Http\Controllers\Admin\PesanController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ForgotPasswordController;
use App\Http\Controllers\Admin\WebsiteSettingController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home', [HomeController::class, 'index'])->name('home.page');
Route::get('/tentang', [TentangController::class, 'index'])->name('tentang');
Route::get('/berita', [BeritaController::class, 'index'])->name('berita');
Route::get('/berita/{id}', [BeritaController::class, 'show'])->name('berita.show');
Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri');
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');
Route::post('/kontak', [PesanController::class, 'store'])->name('kontak.store');

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/forgot-password', [ForgotPasswordController::class, 'show'])->name('forgot.password');
Route::post('/forgot-password', [ForgotPasswordController::class, 'reset'])->name('forgot.password.reset');

Route::prefix('admin')->middleware('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('berita', AdminBeritaController::class)
        ->names('admin.berita')
        ->parameters(['berita' => 'berita']);

    Route::resource('galeri', AdminGaleriController::class)
        ->names('admin.galeri');

    Route::get('/tentang', [AdminTentangController::class, 'index'])
        ->name('admin.tentang.index');

    Route::post('/tentang', [AdminTentangController::class, 'update'])
        ->name('admin.tentang.update');

    Route::resource('kontak', AdminKontakController::class)
        ->names('admin.kontak');

    Route::get('/pesan', [PesanController::class, 'index'])
        ->name('admin.pesan.index');

    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('admin.profile');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('admin.profile.update');

    Route::get('/setting-website', [WebsiteSettingController::class, 'index'])
        ->name('admin.website-settings.index');

    Route::put('/setting-website', [WebsiteSettingController::class, 'update'])
        ->name('admin.website-settings.update');
});
