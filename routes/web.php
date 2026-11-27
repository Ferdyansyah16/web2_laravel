<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

Route::get('/',[App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
Route::post('/login',[App\Http\Controllers\AuthController::class, 'login'])->name('login.process');
Route::post('/logout',[App\Http\Controllers\AuthController::class, 'logout'])->name('logout');  

Route::middleware(['auth'])->group(function () {
    Route::resource('products', ProductController::class);
});