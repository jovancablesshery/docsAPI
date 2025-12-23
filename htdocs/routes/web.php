<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\HeaderController;
use App\Http\Controllers\ApiTesterController;
use Illuminate\Support\Facades\Http;

Route::get('/', [CharacterController::class, 'index'])->name('dashboard');
Route::resource('characters', CharacterController::class);

Route::get('/file/import', fn() => view('file.import'))->name('file.import');
Route::post('/file/import', [CharacterController::class, 'importJson'])->name('file.import.post');

Route::post('/characters/import', [App\Http\Controllers\CharacterController::class, 'importJson'])
     ->name('import.store');

Route::get('/file/new', fn() => view('file.new'))->name('file.new');
Route::post('/file/new', [CharacterController::class, 'store'])->name('file.store');

Route::put('/file/detail', [HeaderController::class, 'update']);
Route::get('/file/detail', [HeaderController::class, 'detail'])->name('file.detail');

Route::post('/file/save-json', [HeaderController::class, 'saveAsJson'])->name('file.saveAsJson');
Route::post('/file/save-response', [HeaderController::class, 'saveApiResponse'])->name('file.saveResponse');

Route::match(['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], '/api/test', [ApiTesterController::class, 'send'])->name('api.test');

Route::get('/cek-model-gemini', function () {
    $apiKey = env('GEMINI_API_KEY'); 
    
    $response = Http::get("https://generativelanguage.googleapis.com/v1beta/models?key={$apiKey}");
    
    return $response->json();
});