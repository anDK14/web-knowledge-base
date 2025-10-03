<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KnowledgeBaseController;

// Route home → Knowledge Base index
Route::get('/', [KnowledgeBaseController::class, 'index'])->name('kb.index');

// ✅ TAMBAHKIN ROUTE INI UNTUK SEARCH
Route::get('/knowledge-base/search', [KnowledgeBaseController::class, 'search'])->name('kb.search');

Route::prefix('website')->group(function () {
    // Halaman utama website
    Route::get('/', [KnowledgeBaseController::class, 'websiteIndex'])->name('kb.website.index');

    // Route dinamis untuk modul
    Route::get('/{moduleSlug}', [KnowledgeBaseController::class, 'moduleDetail'])
        ->where('moduleSlug', '[A-Za-z0-9\-]+')
        ->name('kb.module.detail');

    // Route dinamis untuk submodul
    Route::get('/{moduleSlug}/{submoduleSlug}', [KnowledgeBaseController::class, 'submoduleDetail'])
        ->where([
            'moduleSlug'     => '[A-Za-z0-9\-]+',
            'submoduleSlug'  => '[A-Za-z0-9\-]+',
        ])
        ->name('kb.submodule.detail');
});