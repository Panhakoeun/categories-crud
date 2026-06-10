<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});
Route::resource('categories', CategoryController::class);

Route::get('/about', function () {
    return view('about');
});
