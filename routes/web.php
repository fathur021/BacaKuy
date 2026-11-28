<?php

use App\Http\Controllers\Cms\AnalyticsController;
use App\Http\Controllers\Cms\CategoryController;
use App\Http\Controllers\Cms\CommentController as CmsCommentController;
use App\Http\Controllers\Cms\DashboardController;
use App\Http\Controllers\Cms\MediaController;
use App\Http\Controllers\Cms\PageController as CmsPageController;
use App\Http\Controllers\Cms\PostController;
use App\Http\Controllers\Cms\ReviewController;
use App\Http\Controllers\Cms\SettingController;
use App\Http\Controllers\Cms\TagController;
use App\Http\Controllers\Cms\TeamController;
use App\Http\Controllers\Profile\ProfileController;
use App\Http\Controllers\PublicSite\ArticleController;
use App\Http\Controllers\PublicSite\AuthorController;
use App\Http\Controllers\PublicSite\CategoryController as PublicCategoryController;
use App\Http\Controllers\PublicSite\CommentController as PublicCommentController;
use App\Http\Controllers\PublicSite\FeedController;
use App\Http\Controllers\PublicSite\PageController as PublicPageController;
use App\Http\Controllers\PublicSite\SearchController;
use App\Http\Controllers\PublicSite\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', WelcomeController::class);
Route::get('/search', SearchController::class)->name('search');
Route::get('/feed', [FeedController::class, 'index'])->name('feed');
Route::get('/authors/{user}', [AuthorController::class, 'show'])->name('authors.show');

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified', 'admin'])
    ->name('dashboard');

Route::get('/articles/{post}', [ArticleController::class, 'show'])->name('articles.show');
Route::post('/articles/{post}/comments', [PublicCommentController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('comments.store');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('posts', PostController::class)->except(['show']);
    Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
    Route::resource('categories', CategoryController::class)->except(['show']);

    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::patch('/reviews/{post}/approve', [ReviewController::class, 'approve'])->name('reviews.approve');

    Route::get('/tags', [TagController::class, 'tags'])->name('cms.tags');
    Route::get('/media', [MediaController::class, 'media'])->name('cms.media');
    Route::get('/team', [TeamController::class, 'team'])->name('cms.team');
    Route::post('/team', [TeamController::class, 'storeMember'])->name('cms.team.store');
    Route::patch('/team/{user}/role', [TeamController::class, 'updateRole'])->name('cms.team.role');
    Route::get('/analytics', [AnalyticsController::class, 'analytics'])->name('cms.analytics');
    Route::get('/analytics/export', [AnalyticsController::class, 'exportAnalytics'])->name('cms.analytics.export');

    Route::get('/comments', [CmsCommentController::class, 'comments'])->name('cms.comments');
    Route::patch('/comments/{comment}/approve', [CmsCommentController::class, 'approve'])->name('cms.comments.approve');
    Route::patch('/comments/{comment}/reject', [CmsCommentController::class, 'reject'])->name('cms.comments.reject');

    Route::get('/settings', [SettingController::class, 'edit'])->name('cms.settings');
    Route::patch('/settings', [SettingController::class, 'update'])->name('cms.settings.update');

    Route::get('/pages', [CmsPageController::class, 'index'])->name('cms.pages');
    Route::get('/pages/create', [CmsPageController::class, 'create'])->name('cms.pages.create');
    Route::post('/pages', [CmsPageController::class, 'store'])->name('cms.pages.store');
    Route::get('/pages/{staticPage}/edit', [CmsPageController::class, 'edit'])->name('cms.pages.edit');
    Route::patch('/pages/{staticPage}', [CmsPageController::class, 'update'])->name('cms.pages.update');
    Route::delete('/pages/{staticPage}', [CmsPageController::class, 'destroy'])->name('cms.pages.destroy');
});

Route::get('/categories/{category}', [PublicCategoryController::class, 'show'])->name('categories.show');
Route::get('/halaman/{staticPage:slug}', [PublicPageController::class, 'show'])->name('pages.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
