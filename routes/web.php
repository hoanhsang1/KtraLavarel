<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\FoodController;

Route::get('/', [FoodController::class, 'index'])->name('home');
Route::get('/category/{category}', [FoodController::class, 'byCategory'])->name('foods.category');
Route::resource('foods', FoodController::class);
