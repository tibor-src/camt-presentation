<?php

use App\Http\Controllers\DebugKeyController;
use App\Http\Controllers\SlideController;
use App\Http\Controllers\SlideSyncController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SlideController::class, 'home'])->name('home');
Route::get('/slides', [SlideController::class, 'home'])->name('slides.index');
Route::get('/slides/{slide}', [SlideController::class, 'show'])->whereNumber('slide')->name('slides.show');
Route::get('/presenter/{slide}', [SlideController::class, 'presenter'])->whereNumber('slide')->name('slides.presenter');
Route::get('/sync', [SlideSyncController::class, 'show'])->name('slides.sync.show');
Route::post('/sync', [SlideSyncController::class, 'update'])->name('slides.sync.update');
Route::post('/debug/key', [DebugKeyController::class, 'store'])->name('debug.key');
