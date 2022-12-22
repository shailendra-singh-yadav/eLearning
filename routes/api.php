<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::controller(AuthApiController::class)->group(function(){
    Route::post('register', 'register');
    Route::post('login', 'login');

    // Route::post('login', [AuthApiController::class, 'signin']);
    // Route::post('register', [AuthApiController::class, 'signup']);
}); 

 //Route::post('login', [AuthApiController::class, 'login']);
     
Route::middleware('auth:sanctum')->group( function () {
    //Route::resource('blogs', BlogController::class);
    Route::post('userlist',[App\Http\Controllers\Api\AuthApiController::class, 'user_list']);
});
