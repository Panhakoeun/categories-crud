<?php

use App\Http\Controllers\CategoryApiController;
use Illuminate\Support\Facades\Route;

Route::apiResource('categories', CategoryApiController::class)->names([
    'index' => 'api.categories.index',
    'store' => 'api.categories.store',
    'show' => 'api.categories.show',
    'update' => 'api.categories.update',
    'destroy' => 'api.categories.destroy',
]);
