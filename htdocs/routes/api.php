<?php

use App\Http\Controllers\ApiTesterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CharacterController;

Route::post('/test', [ApiTesterController::class, 'send']);
Route::post('/file/new', [CharacterController::class, 'store']);
