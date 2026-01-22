<?php

use Calema\AnnouncementSystem\Http\Controllers\UserAnnouncementController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('api/announcements')->name('api.announcements.')->group(function () {
    Route::get('/unread-count', [UserAnnouncementController::class, 'unreadCount'])->name('unread-count');
    Route::post('/{announcement}/mark-as-read', [UserAnnouncementController::class, 'markAsRead'])->name('mark-as-read');
});
