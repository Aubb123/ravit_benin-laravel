<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route api 
Route::controller(ApiController::class)->group(function () {
    Route::post('mobile/payement', 'payement')->name('mobile.payement');
    Route::post('callback', 'callback')->name('mobile.callback');
    // Route::post('/callback',[\App\Http\Controllers\ApiController::class,'callback']);
});
