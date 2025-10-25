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
// Route untuk FAQ Lengkap
// -----------------------------------------------------------------------------
Route::get('/faq', [KnowledgeBaseController::class, 'faqIndex'])
    ->name('knowledge-base.faq.index');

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

    // Halaman detail modul website (dinamis)
    Route::get('/{moduleSlug}', [KnowledgeBaseController::class, 'websiteModuleDetail'])
        ->where('moduleSlug', '[A-Za-z0-9\-]+')
        ->name('kb.website.module.detail');

    // Halaman detail fitur website (dinamis)
    Route::get('/{moduleSlug}/{featureSlug}', [KnowledgeBaseController::class, 'websiteFeatureDetail'])
        ->where([
            'moduleSlug'    => '[A-Za-z0-9\-]+',
            'featureSlug' => '[A-Za-z0-9\-]+',
        ])
        ->name('kb.website.feature.detail');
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