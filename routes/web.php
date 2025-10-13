<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KnowledgeBaseController;

// -----------------------------------------------------------------------------
// Route Home (Index Knowledge Base)
// -----------------------------------------------------------------------------
Route::get('/', [KnowledgeBaseController::class, 'index'])
    ->name('kb.index');

// -----------------------------------------------------------------------------
// Route Pencarian Knowledge Base
// -----------------------------------------------------------------------------
Route::get('/knowledge-base/search', [KnowledgeBaseController::class, 'search'])
    ->name('kb.search');

// -----------------------------------------------------------------------------
// Route untuk Tampilan Mobile
// -----------------------------------------------------------------------------
Route::get('/mobile', [KnowledgeBaseController::class, 'mobileIndex'])
    ->name('knowledge-base.mobile.index');

// -----------------------------------------------------------------------------
// Route untuk Website (Prefix: /website)
// -----------------------------------------------------------------------------
Route::prefix('website')->group(function () {

    // Halaman utama website KB
    Route::get('/', [KnowledgeBaseController::class, 'websiteIndex'])
        ->name('kb.website.index');

    // Halaman detail modul (dinamis)
    Route::get('/{moduleSlug}', [KnowledgeBaseController::class, 'moduleDetail'])
        ->where('moduleSlug', '[A-Za-z0-9\-]+')
        ->name('kb.module.detail');

    // Halaman detail submodul (dinamis)
    Route::get('/{moduleSlug}/{submoduleSlug}', [KnowledgeBaseController::class, 'submoduleDetail'])
        ->where([
            'moduleSlug'    => '[A-Za-z0-9\-]+',
            'submoduleSlug' => '[A-Za-z0-9\-]+',
        ])
        ->name('kb.submodule.detail');
});

// -----------------------------------------------------------------------------
// Route untuk Mobile (Prefix: /mobile)
// -----------------------------------------------------------------------------
Route::prefix('mobile')->group(function () {
    // Halaman detail modul mobile (dinamis)
    Route::get('/{moduleSlug}', [KnowledgeBaseController::class, 'mobileModuleDetail'])
        ->where('moduleSlug', '[A-Za-z0-9\-]+')
        ->name('kb.mobile.module.detail');

    // Halaman detail fitur mobile (dinamis)
    Route::get('/{moduleSlug}/{featureSlug}', [KnowledgeBaseController::class, 'mobileFeatureDetail'])
        ->where([
            'moduleSlug' => '[A-Za-z0-9\-]+',
            'featureSlug' => '[A-Za-z0-9\-]+',
        ])
        ->name('kb.mobile.feature.detail');
});
// routes\web.php