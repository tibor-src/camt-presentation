<?php

use App\Http\Controllers\SlideController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SlideController::class, 'home'])->name('home');
Route::get('/slides/{slide}', [SlideController::class, 'show'])->whereNumber('slide')->name('slides.show');
Route::get('/presenter/{slide}', [SlideController::class, 'presenter'])->whereNumber('slide')->name('slides.presenter');
