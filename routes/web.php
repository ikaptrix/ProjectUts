<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});
Route::get('/gallery', function () {
    return view('gallery');
});
Route::get('/about', function () {
    return view('about');
});
Route::get('/dashboard', function () {
    return view('admin.dashboard');
});
Route::get('/users', function () {
    return view('admin.users');
});

Route::middleware('auth')->group(function(){
    Route::get('/dashboard', function(){
        return view('admin.dashboard');
    })->name('dashboard');
Route::get('/users',[UserController::class,'index'])->name('users.index');
Route::get('/users/create',[UserController::class,'create'])->name('users.create');
Route::post('/users',[UserController::class,'store'])->name('users.store');
Route::get('/users/{id}/edit',[UserController::class,'edit'])->name('users.edit');
Route::put('/users/{id}',[UserController::class,'update'])->name('users.update');
Route::delete('/users/{id}',[UserController::class,'destroy'])->name('users.destroy');
});

Route::controller(LoginController::class)->group(function(){
    Route::get('login','showLoginForm')->name('login');
    Route::post('login','loginUser')->name('login');
});

use App\Http\Controllers\ProductController;
Route::middleware(['auth'])->group(function(){
    Route::resource('products', ProductController::class);
});