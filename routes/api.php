<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\UserLicenseController;

Route::get('users', [UserController::class, 'index']);
Route::get('products', [ProductController::class, 'index']);
Route::post('orders', [OrderController::class, 'store']);
Route::get('users/{user}/licenses', [UserLicenseController::class, 'index']);
