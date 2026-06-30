<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostsController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('posts/generate', [PostsController::class, 'generate'])->name('posts.generate');
Route::resource('posts', PostsController::class);

