<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [PageController::class, 'home'])->name('home');

// Products
Route::prefix('category')->group(function () {
    Route::get('/food-beverage', [PageController::class, 'foodBeverage']);
    Route::get('/beauty-health', [PageController::class, 'beautyHealth']);
    Route::get('/home-care', [PageController::class, 'homeCare']);
    Route::get('/baby-kid', [PageController::class, 'babyKid']);
});

// User
Route::get('/user/{id}/name/{name}', [PageController::class, 'user']);

//POS
Route::get('/sales', [PageController::class, 'sales']);