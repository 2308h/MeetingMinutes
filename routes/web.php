<?php

use App\Http\Controllers\ActionItemController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MeetingMinuteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check()
    ? redirect()->route('dashboard')
    : redirect()->route('login'));

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('meeting-minutes', MeetingMinuteController::class);

    Route::get('/action-items', [ActionItemController::class, 'index'])->name('action-items.index');
    Route::post('/meeting-minutes/{meetingMinute}/action-items', [ActionItemController::class, 'store'])->name('action-items.store');
    Route::get('/action-items/{actionItem}/edit', [ActionItemController::class, 'edit'])->name('action-items.edit');
    Route::put('/action-items/{actionItem}', [ActionItemController::class, 'update'])->name('action-items.update');
    Route::patch('/action-items/{actionItem}/toggle', [ActionItemController::class, 'toggle'])->name('action-items.toggle');
    Route::delete('/action-items/{actionItem}', [ActionItemController::class, 'destroy'])->name('action-items.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
