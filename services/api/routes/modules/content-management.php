<?php

declare(strict_types=1);

use App\Modules\ContentManagement\Announcements\Controllers\AnnouncementController;
use App\Modules\ContentManagement\Articles\Controllers\ArticleController;
use App\Modules\ContentManagement\Banners\Controllers\BannerController;
use App\Modules\ContentManagement\FeaturedContent\Controllers\FeaturedContentController;
use App\Modules\ContentManagement\Media\Controllers\MediaAssetController;
use App\Modules\ContentManagement\Pages\Controllers\ContentPageController;
use App\Modules\ContentManagement\Pages\Controllers\JobOpeningController;
use App\Modules\ContentManagement\SEO\Controllers\SeoMetadataController;
use Illuminate\Support\Facades\Route;

// Announcements: announcements.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('content-management/announcements')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [AnnouncementController::class, 'index']);
        Route::get('/{id}', [AnnouncementController::class, 'show']);
        Route::post('/', [AnnouncementController::class, 'store'])->middleware('transactional');
        Route::patch('/{id}', [AnnouncementController::class, 'update'])->middleware('transactional');
        Route::post('/{id}/publish', [AnnouncementController::class, 'publish'])->middleware('transactional');
        Route::post('/{id}/archive', [AnnouncementController::class, 'archive'])->middleware('transactional');
    });

// Articles: articles.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('content-management/articles')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [ArticleController::class, 'index']);
        Route::get('/{id}', [ArticleController::class, 'show']);
        Route::post('/', [ArticleController::class, 'store'])->middleware('transactional');
        Route::patch('/{id}', [ArticleController::class, 'update'])->middleware('transactional');
        Route::post('/{id}/publish', [ArticleController::class, 'publish'])->middleware('transactional');
        Route::post('/{id}/unpublish', [ArticleController::class, 'unpublish'])->middleware('transactional');
        Route::post('/{id}/archive', [ArticleController::class, 'archive'])->middleware('transactional');
    });

// Banners: banners.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('content-management/banners')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [BannerController::class, 'index']);
        Route::get('/{id}', [BannerController::class, 'show']);
        Route::post('/', [BannerController::class, 'store'])->middleware('transactional');
        Route::patch('/{id}', [BannerController::class, 'update'])->middleware('transactional');
    });

// FeaturedContent: featured content.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('content-management/featured-content')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [FeaturedContentController::class, 'index']);
        Route::get('/{id}', [FeaturedContentController::class, 'show']);
        Route::post('/', [FeaturedContentController::class, 'store'])->middleware('transactional');
        Route::patch('/{id}', [FeaturedContentController::class, 'update'])->middleware('transactional');
    });

// Pages: pages.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('content-management/pages')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [ContentPageController::class, 'index']);
        Route::get('/{id}', [ContentPageController::class, 'show']);
        Route::post('/', [ContentPageController::class, 'store'])->middleware('transactional');
        Route::patch('/{id}', [ContentPageController::class, 'update'])->middleware('transactional');
        Route::post('/{id}/publish', [ContentPageController::class, 'publish'])->middleware('transactional');
        Route::post('/{id}/unpublish', [ContentPageController::class, 'unpublish'])->middleware('transactional');
        Route::post('/{id}/archive', [ContentPageController::class, 'archive'])->middleware('transactional');
    });

// SEO: s e o.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('content-management/seo')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [SeoMetadataController::class, 'index']);
        Route::get('/{id}', [SeoMetadataController::class, 'show']);
        Route::post('/', [SeoMetadataController::class, 'store'])->middleware('transactional');
        Route::patch('/{id}', [SeoMetadataController::class, 'update'])->middleware('transactional');
    });

// Media: the acting workspace's pictures, under the content-management names.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('content-management/media')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [MediaAssetController::class, 'index']);
        Route::get('/{id}', [MediaAssetController::class, 'detail']);
        Route::post('/', [MediaAssetController::class, 'store']);
        Route::post('/{id}/archive', [MediaAssetController::class, 'archive']);
    });

// Pages: pages.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('content-management/pages/job-openings')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [JobOpeningController::class, 'index']);
        Route::get('/{id}', [JobOpeningController::class, 'show']);
        Route::post('/', [JobOpeningController::class, 'store'])->middleware('transactional');
        Route::patch('/{id}', [JobOpeningController::class, 'update'])->middleware('transactional');
        Route::post('/{id}/publish', [JobOpeningController::class, 'publish'])->middleware('transactional');
        Route::post('/{id}/close', [JobOpeningController::class, 'close'])->middleware('transactional');
    });
