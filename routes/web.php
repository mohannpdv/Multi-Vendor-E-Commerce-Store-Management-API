<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Foundation\Console\RouteCacheCommand;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get("categories",[CategoryController::class,"index"]);  