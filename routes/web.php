<?php

use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// 管理用の全件一覧。resource の /articles より先に定義する。
Route::get('articles/all', [ArticleController::class, 'all'])
    ->name('articles.all');

Route::resource('articles', ArticleController::class);
