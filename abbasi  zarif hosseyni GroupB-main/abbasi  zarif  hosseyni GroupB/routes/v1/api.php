<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::get('/user/{user}/token' , [\App\Http\Controllers\UserController::class , 'createToken']);

Route::post('/product/store' , [\App\Http\Controllers\ProductController::class , 'store']);
Route::post('/customer/store' , [\App\Http\Controllers\CustomerController::class  , 'store']);
Route::post('/order/store' , [\App\Http\Controllers\OrderController::class  , 'store']);
Route::post('/flight/store',[\App\Http\Controllers\FlightController::class]);



Route::get('/product/{product}/show',[\App\Http\Controllers\ProductController::class, 'show']);
Route::get('/customer/{customer}/show',[\App\Http\Controllers\CustomerController::class, 'show']);
Route::get('/order/{order}/show',[\App\Http\Controllers\OrderController::class, 'show']);



Route::put('/product/{product}/update' , [\App\Http\Controllers\ProductController::class , 'update']);
Route::put('/customer/{customer}/update' , [\App\Http\Controllers\CustomerController::class , 'update']);
Route::put('/order/{order}/update' , [\App\Http\Controllers\OrderController::class , 'update']);



Route::delete('/product/{product}/delete' , [\App\Http\Controllers\ProductController::class , 'delete']);
Route::delete('/customer/{customer}/delete' , [\App\Http\Controllers\CustomerController::class , 'delete']);
Route::delete('/order/{order}/delete' , [\App\Http\Controllers\OrderController::class , 'delete']);



Route::middleware('auth:sanctum')->group(function (){
    Route::put('user/{user}/update' , [\App\Http\Controllers\UserController::class, 'update']);
});


