<?php

use App\Http\Controllers\CommunityController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PastoralController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Home', [
        'parishHistory' => \App\Models\Page::active()->where('slug', 'historia')->firstOrFail(),
        'upcomingEvents' => \App\Models\Event::active()->upcoming()->take(6)->get(),
        'latestPosts' => \App\Models\Post::published()->latest()->take(6)->get(),
        'latestPhotos' => \App\Models\Photo::active()->ordered()->take(8)->get(),
    ]);
})->name('home');

Route::get('/agenda', [EventController::class, 'index'])->name('agenda');
Route::get('/agenda/{event}', [EventController::class, 'show'])->name('agenda.show');

Route::get('/pastorais', [PastoralController::class, 'index'])->name('pastorais');
Route::get('/pastorais/{pastoral}', [PastoralController::class, 'show'])->name('pastorais.show');

Route::get('/comunidades', [CommunityController::class, 'index'])->name('comunidades');
Route::get('/comunidades/{community}', [CommunityController::class, 'show'])->name('comunidades.show');

Route::get('/noticias', [PostController::class, 'index'])->name('noticias');
Route::get('/noticias/{post}', [PostController::class, 'show'])->name('noticias.show');

Route::get('/galeria', [PhotoController::class, 'index'])->name('galeria');

Route::get('/pagina/{page:slug}', [PageController::class, 'show'])->name('page.show');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
