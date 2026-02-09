<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\OrderApiController;

Route::middleware('auth:sanctum')->get('/orders', [OrderApiController::class, 'index']);
