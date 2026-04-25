<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::patch('/profile/carte', [ProfileController::class, 'updateCarte'])->name('carte.update');
});

require __DIR__.'/auth.php';


// /articles
/* Route::get('/articles',[ArticleController::class,'index'])->name('articles.index')->middleware('auth');
Route::get('/articles/{article}',[ArticleController::class,'show'])->name('articles.show')->middleware('auth');
Route::get('/articles/create',[ArticleController::class,'create'])->name('articles.create')->middleware('auth');
Route::post('/articles',[ArticleController::class,'store'])->name('articles.store')->middleware('auth');
Route::get('/articles/{article}/edit',[ArticleController::class,'edit']);
Route::put('/articles/{article}',[ArticleController::class,'update']);
Route::delete('/articles/{article}',[ArticleController::class,'destroy']); */

Route::resource('/articles',ArticleController::class)->middleware('auth');

Route::post('/articles/{article}/comments', [CommentController::class,'store'])->name('comments.store')->middleware('auth');


