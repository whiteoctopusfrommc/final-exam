<?php
/*
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('app');
});
*/

use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::name('front.')->group(function(){

    Route::get('/', [PageController::class, 'home'])->name('home');
    Route::get('/about', [PageController::class, 'about'])->name('about');
    Route::get('/contact-support', [PageController::class, 'contact'])->name('support');

    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
//    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
//    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
//    Route::get('/posts/1/edit', [PostController::class, 'edit'])->name('posts.edit');
//    Route::patch('/posts/1', [PostController::class, 'update'])->name('posts.update');
//    Route::delete('/posts/1', [PostController::class, 'destroy'])->name('posts.destroy');
//    Route::resource('posts', PostController::class)->only(['show', 'index']);
});



// Auth::routes();

//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


// require_once(__DIR__."/../routes/dashboard.php");

