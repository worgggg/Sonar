<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ArtistController;
use App\Http\Controllers\Admin\TrackController;
use App\Http\Controllers\LikeController;

Route::get('/likes', [LikeController::class, 'index'])->name('likes.index');
Route::post('/tracks/{track}/like', [LikeController::class, 'toggle'])->name('tracks.like.toggle');
/*
|--------------------------------------------------------------------------
| Public pages
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/charts', [PageController::class, 'charts'])->name('charts');
Route::get('/artist/{slug}', [PageController::class, 'artist'])->name('artist.show');


/*
|--------------------------------------------------------------------------
| Authenticated user pages
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::post('/tracks/{track}/like', [LikeController::class, 'toggle'])->name('tracks.like.toggle');
    Route::get('/account', [PageController::class, 'account'])->name('account');
    Route::get('/playlists', [PageController::class, 'playlists'])->name('playlists');
    Route::get('/settings', [PageController::class, 'settings'])->name('settings');
    Route::get('/player', [PageController::class, 'player'])->name('player.fullscreen');
    Route::get('/my-music', [PageController::class, 'myMusic'])->name('my-music');

    // Breeze profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin pages (auth + admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        // ARTISTS
        Route::get('/artists', [ArtistController::class, 'index'])
            ->name('artists.index');

        Route::get('/artists/create', [ArtistController::class, 'create'])
            ->name('artists.create');

        Route::post('/artists', [ArtistController::class, 'store'])
            ->name('artists.store');

        // TRACKS (следующий шаг)
        Route::get('/tracks', [TrackController::class, 'index'])
            ->name('tracks.index');

        Route::get('/tracks/create', [TrackController::class, 'create'])
            ->name('tracks.create');

        Route::post('/tracks', [TrackController::class, 'store'])
            ->name('tracks.store');
    });

require __DIR__ . '/auth.php';
