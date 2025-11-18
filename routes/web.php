<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;

// Route::get('/', function () {
//     return view('welcome');
// });
// Route::get('/home', function () {
//     return view('home');
// });




Route::get('/', [ArticleController::class, 'index']);
Route::resource('articles', ArticleController::class);