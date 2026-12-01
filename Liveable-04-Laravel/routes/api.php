<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ImovelController;

/* Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum'); */
Route::get('/', function () {
    return view('homepage');
});
Route::middleware('guest')->group(function() {
    Route::get('/signup', [AuthController::class, 'signupForm']);
    Route::post('/signup', [AuthController::class, 'signup']);
});
Route::get('/signin', [AuthController::class, 'signinForm']);
Route::post('signin', [AuthController::class, 'signin']);

Route::middleware('auth')->group(function () {
    Route::resource('imovel', ImovelController::class);
    Route::get('/imovel/request', [ImovelController::class, 'requestForm']);
    Route::post('/imovel/request', [ImovelController::class, 'request']);
    Route::get('/profile', [AuthController::class, 'showProfile']);
});