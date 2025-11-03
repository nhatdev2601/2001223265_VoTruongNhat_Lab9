<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Demo throttle - API giới hạn tần suất
Route::middleware(['throttle:60,1'])->group(function () {
    Route::get('/api/public-info', function () {
        return response()->json(['status' => 'ok', 'time' => now()]);
    });
});

// Articles - Public routes (view only)
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');

// Articles - Protected routes (require authentication) - PUT BEFORE {article} routes
Route::middleware('auth')->group(function () {
    Route::get('/articles/create', [ArticleController::class, 'create'])
        ->name('articles.create')
        ->middleware('can:create,App\Models\Article');
    Route::post('/articles', [ArticleController::class, 'store'])
        ->name('articles.store')
        ->middleware('can:create,App\Models\Article');
    Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])
        ->name('articles.edit')
        ->middleware('can:update,article');
    Route::put('/articles/{article}', [ArticleController::class, 'update'])
        ->name('articles.update')
        ->middleware('can:update,article');
    Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])
        ->name('articles.destroy')
        ->middleware('can:delete,article');
});

// Articles - Dynamic routes with parameters (PUT AFTER specific routes)
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');

// Admin area - Protected routes (require auth + admin)
Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/articles', [ArticleController::class, 'adminIndex'])->name('admin.articles.index');
        Route::resource('articles', ArticleController::class, ['as' => 'admin']);
    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
