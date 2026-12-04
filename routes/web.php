<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\Role;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', function (){
        return view('user.register');
    })->name('register');
    Route::post('/register', [UserController::class, 'registerPost'])->name('register.post');

    Route::get('/login', function (){
        return view('user.login');
    })->name('login');
    Route::post('/login', [UserController::class, 'loginPost'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::get('/logout', [UserController::class, 'logout'])->name('logout');

    Route::get('/courses', [ApplicationController::class, 'courseView'])->name('courses');
    Route::post('/courses', [ApplicationController::class, 'coursePost'])->name('courses.post');

    Route::get('/profile', [UserController::class, 'profileView'])->name('profile');
    Route::post('/profile', [UserController::class, 'reviewStore'])->name('reviewStore');

    Route::middleware(Role::class)->group(function () {
        Route::get('/admin', [AdminController::class, 'adminView'])->name('admin');
        Route::post('/admin', [AdminController::class, 'changeStatus'])->name('changeStatus');
    });
});


