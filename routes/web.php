<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CmsPageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', WelcomeController::class);
Route::get('/search', SearchController::class)->name('search');
Route::get('/authors/{user}', [AuthorController::class, 'show'])->name('authors.show');

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/articles/{post}', [ArticleController::class, 'show'])->name('articles.show');

Route::middleware('auth')->group(function () {
    Route::resource('posts', PostController::class)->except(['show']);
    Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
    Route::resource('categories', CategoryController::class)->except(['show']);

    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::patch('/reviews/{post}/approve', [ReviewController::class, 'approve'])->name('reviews.approve');

    Route::get('/tags', [CmsPageController::class, 'tags'])->name('cms.tags');
    Route::get('/media', [CmsPageController::class, 'media'])->name('cms.media');
    Route::get('/team', [CmsPageController::class, 'team'])->name('cms.team');
    Route::get('/analytics', [CmsPageController::class, 'analytics'])->name('cms.analytics');
    Route::get('/comments', [CmsPageController::class, 'comments'])->name('cms.comments');
    Route::get('/settings', [CmsPageController::class, 'settings'])->name('cms.settings');
    Route::get('/pages', [CmsPageController::class, 'pages'])->name('cms.pages');
});

Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
