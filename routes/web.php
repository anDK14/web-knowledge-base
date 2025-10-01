<?php
// we.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KnowledgeBaseController;

Route::get('/', function () {
    return view('knowledge-base.index'); // halaman utama Knowledge Base
});

Route::prefix('website')->group(function () {
    // Halaman utama website
    Route::get('/', [KnowledgeBaseController::class, 'websiteIndex']);

    // Route dinamis untuk semua modul
    Route::get('/{moduleSlug}', [KnowledgeBaseController::class, 'moduleDetail'])
        ->where('moduleSlug', '[A-Za-z0-9\-]+'); // filter slug agar aman

    // Route dinamis untuk submodul
    Route::get('/{moduleSlug}/{submoduleSlug}', [KnowledgeBaseController::class, 'submoduleDetail'])
        ->where([
            'moduleSlug' => '[A-Za-z0-9\-]+',
            'submoduleSlug' => '[A-Za-z0-9\-]+'
        ]); // filter slug agar aman
});
