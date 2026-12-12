<?php

use App\Http\Controllers\Site\PageController;
use App\Models\Page;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/research', [PageController::class, 'research'])->name('research');
Route::get('/publications', [PageController::class, 'publications'])->name('publications');
Route::get('/teaching', [PageController::class, 'teaching'])->name('teaching');
Route::get('/community', [PageController::class, 'community'])->name('community');
Route::get('/international', [PageController::class, 'international'])->name('international');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::get('/p/{page:slug}', [PageController::class, 'custom'])->name('page.show');

Route::middleware(['auth'])->get('dashboard', function () {
    return request()->user()?->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('home');
})->name('dashboard');

require __DIR__.'/settings.php';
require __DIR__.'/admin.php';

Route::get('/sitemap.xml', function () {
    $pages = Page::query()->published()->orderBy('sort')->get();

    return response()
        ->view('sitemap', ['pages' => $pages])
        ->header('Content-Type', 'application/xml');
})->name('sitemap');

Route::get('/robots.txt', function () {
    return response(
        "User-agent: *\nAllow: /\n\nSitemap: ".url('/sitemap.xml')."\n",
        200,
        ['Content-Type' => 'text/plain'],
    );
})->name('robots');
