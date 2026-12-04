<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');


Route::get('/register', function (){
    return view('user.register');
})->name('register');
Route::post('/register', [UserController::class, 'registerPost'])->name('register.post');
