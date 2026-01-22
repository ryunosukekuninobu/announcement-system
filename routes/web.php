<?php

use Calema\AnnouncementSystem\Http\Controllers\AnnouncementController;
use Calema\AnnouncementSystem\Http\Controllers\UserAnnouncementController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    // Admin routes for managing announcements
    Route::prefix('announcements/admin')->name('announcements.')->group(function () {
        Route::get('/', [AnnouncementController::class, 'index'])->name('index');
        Route::get('/create', [AnnouncementController::class, 'create'])->name('create');
        Route::post('/', [AnnouncementController::class, 'store'])->name('store');
        Route::get('/{announcement}', [AnnouncementController::class, 'show'])->name('show');
        Route::delete('/{announcement}', [AnnouncementController::class, 'destroy'])->name('destroy');
        Route::post('/{announcement}/publish', [AnnouncementController::class, 'publish'])->name('publish');
    });

    // User routes for viewing announcements
    Route::prefix('announcements')->name('announcements.user.')->group(function () {
        Route::get('/', [UserAnnouncementController::class, 'index'])->name('index');
        Route::get('/{announcement}', [UserAnnouncementController::class, 'show'])->name('show');
    });
});
