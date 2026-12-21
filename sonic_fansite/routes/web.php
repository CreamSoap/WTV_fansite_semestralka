<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WikiController;
use App\Http\Controllers\NewsController;

Route::view('/', 'pages.home')->name('home');
Route::view('/forum', 'pages.forum')->name('forum');
Route::get('/news', [NewsController::class, 'index'])->name('news');
Route::view('/about', 'pages.about')->name('about');
Route::get('/wiki', [WikiController::class, 'index'])->name('wiki.index');
Route::get('/wiki/category/{file_path}', [WikiController::class, 'category'])->name('wiki.category');
Route::get('/wiki/{file_path}', [WikiController::class, 'show'])->name('wiki.show');