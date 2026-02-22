<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CustomerController;

//Route::get('/customers', [CustomerController::class, 'index']);
Route::get('/test', function () {
    return 'API routes loaded';
});

Route::middleware('auth.basic')
    ->get('/customers', [CustomerController::class, 'index']);
