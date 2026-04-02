<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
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

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });
Route::middleware('throttle:3,1')->group(function(){

    Route::controller(UserController::class)->group(function(){
        Route::post('/register','register');
        Route::post('/login','login');
    });
});

Route::middleware(['auth:sanctum','admin'])->group(function(){
    Route::controller(UserController::class)->group(function(){
    Route::get('/user','getUser');
    Route::get('/user/{id}','showuser');
});
Route::controller(ProductController::class)->group(function(){
    Route::get('/product','product');
    Route::get('/get/{id}','getproduct');
    Route::post('/insert','insert');
    Route::post('/edit/{id}','edit');
    Route::delete('/delete/{id}','delete');
});
});