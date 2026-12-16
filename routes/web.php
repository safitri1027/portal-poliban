<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/profil', [PublicController::class, 'profile'])->name('profile');
Route::get('/program-studi', [PublicController::class, 'studyPrograms'])->name('study-programs');
Route::get('/fasilitas', [PublicController::class, 'facilities'])->name('facilities');
Route::get('/berita', [PublicController::class, 'newsIndex'])->name('news.index');
Route::get('/berita/{slug}', [PublicController::class, 'newsShow'])->name('news.show');
Route::get('/pengumuman/{slug}', [PublicController::class, 'announcementShow'])->name('announcements.show');
Route::get('/agenda', [PublicController::class, 'agenda'])->name('agenda');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:admin,editor')->group(function () {
        foreach (['berita' => 'news', 'pengumuman' => 'announcements'] as $segment => $prefix) {
            Route::get($segment, [PostController::class, 'index'])->name($prefix.'.index');
            Route::get($segment.'/tambah', [PostController::class, 'create'])->name($prefix.'.create');
            Route::post($segment, [PostController::class, 'store'])->name($prefix.'.store');
            Route::get($segment.'/{post}/ubah', [PostController::class, 'edit'])->name($prefix.'.edit');
            Route::put($segment.'/{post}', [PostController::class, 'update'])->name($prefix.'.update');
            Route::delete($segment.'/{post}', [PostController::class, 'destroy'])->name($prefix.'.destroy');
        }
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('hero-slider', HeroSlideController::class)
            ->parameters(['hero-slider' => 'heroSlide'])
            ->except(['show'])
            ->names('hero-slides');

        Route::get('halaman', [PageController::class, 'index'])->name('pages.index');
        Route::get('halaman/{page}/ubah', [PageController::class, 'edit'])->name('pages.edit');
        Route::put('halaman/{page}', [PageController::class, 'update'])->name('pages.update');

        Route::resource('program-studi', StudyProgramController::class)
            ->parameters(['program-studi' => 'studyProgram'])
            ->except(['show'])
            ->names('study-programs');

        Route::resource('fasilitas', FacilityController::class)
            ->parameters(['fasilitas' => 'facility'])
            ->except(['show'])
            ->names('facilities');

        Route::resource('testimoni', TestimonialController::class)
            ->parameters(['testimoni' => 'testimonial'])
            ->except(['show'])
            ->names('testimonials');

        Route::resource('tautan', SiteLinkController::class)
            ->parameters(['tautan' => 'siteLink'])
            ->except(['show'])
            ->names('site-links');

        Route::resource('agenda', EventController::class)
            ->parameters(['agenda' => 'event'])
            ->except(['show'])
            ->names('events');

        Route::resource('pengguna', UserController::class)
            ->parameters(['pengguna' => 'user'])
            ->except(['show'])
            ->names('users');
    });
});
