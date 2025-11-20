<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\TopController;


// トップページ
Route::get('/', [VideoController::class, 'index']);

// アバウトページ
Route::get('/about', [TopController::class, 'about'])->name('about');

//記事3つ追加
Route::view('/article1', 'articles.article1');
Route::view('/article2', 'articles.article2');
Route::view('/article3', 'articles.article3');

