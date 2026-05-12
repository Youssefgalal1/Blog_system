<?php

use App\Http\Controllers\AjaxTagController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\PostsController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\TagsController;
use App\Http\Controllers\UsersController as ControllersUsersController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
    //     return view('welcome');
    // });
Route::get('/',[PostsController::class,"home"])->name('posts.home');
Route::post('/posts/search',[PostsController::class,'search'])->name('posts.search');


// middleware ......................................................
Route::middleware('auth')->group(function(){
Route::get('/posts',[PostsController::class ,"index"])->name('posts.index');

Route::get('/posts/create',[PostsController::class,'create'])->name('posts.create');

Route::post('/posts',[PostsController::class,'store'])->name('posts.store');

Route::get('/posts/{post}',[PostsController::class,'show'])->name('posts.show');

Route::get('/posts/{post}/edit',[PostsController::class,'edit'])->name('posts.edit');

Route::put('/posts/{post}',[PostsController::class,'update'])->name('posts.update');

Route::delete('/posts/{post}',[PostsController::class,'destroy'])->name('posts.destroy');


// ............................................................................

// Route::get('/users',[UsersController::class,'index'])->name('users.index');

// Route::get('/users/create',[UsersController::class,'create'])->name('users.create');

// Route::post('/users',[UsersController::class,'store'])->name('users.store');

// Route::delete('/users/{user}',[UsersController::class,'destroy'])->name('users.destroy');

// Route::get('/users/{user}/edit',[UsersController::class,'edit'])->name('users.edit');

// Route::put('/users/{user}',[UsersController::class,'update'])->name('users.update');

Route::resource('users',UsersController::class);//->middleware('can:admin-control');

Route::get('users/{user}/posts',[UsersController::class, 'posts'])->name('user.posts');

Route::resource('tags',TagsController::class);//->middleware('can:admin-control');
Route::resource('ajax-tags',AjaxTagController::class)->middleware('can:admin-control');
});
//......................................................


Auth::routes();

Route::get('/debug', function () {
    dd([
        'user' => auth()->user(),
        'type' => auth()->user()->type ?? 'NOT LOGGED IN',
        'is_admin' => auth()->user()->type == 'admin',
    ]);
});