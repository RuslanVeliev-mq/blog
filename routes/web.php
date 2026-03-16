<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Post\CreateController;
use App\Http\Controllers\Post\DestroyController;
use App\Http\Controllers\Post\EditController;
use App\Http\Controllers\Post\IndexController;
use App\Http\Controllers\Post\ShowController;
use App\Http\Controllers\Post\StoreController;
use App\Http\Controllers\Post\UpdateController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TestController;
use App\Http\Middleware\HomeMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware([HomeMiddleware::class])->group(function() {
    Route::get('/', IndexController::class)->name('posts.index');
    Route::get('/posts/create', CreateController::class)->name('posts.create')->middleware('auth');
    Route::post('/posts', StoreController::class)->name('posts.store');
    Route::get('/posts/{post}', ShowController::class)->name('posts.show');
    Route::get('/posts/{post}/edit', EditController::class)->name('posts.edit');
    Route::patch('/posts/{post}', UpdateController::class)->name('posts.update');
    Route::delete('/posts/{post}', DestroyController::class)->name('posts.destroy');
});


//Route::get('/admin/posts', [AdminController::class, 'index'])->name('admin.post.index');
//Route::get('/', IndexController::class)->name('posts.index');


Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');


Route::get('/test', [TestController::class, 'index'])->name('test');

