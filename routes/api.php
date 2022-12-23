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

/*====== Basic Auth ========*/ 

Route::controller(AuthApiController::class)->middleware('basicAuth')->group(function(){
    Route::post('register', 'register');
    Route::post('login', 'login');
}); 



<<<<<<< HEAD
/*====== Auth Token Consumer Api ========*/ 
=======
/*====== Auth Token ========*/ 
>>>>>>> 75454e3778d78bfec16dfe63aec2f44df383e581

Route::middleware('auth:sanctum')->group( function () {
    //Route::resource('blogs', BlogController::class);
    Route::post('userlist',[App\Http\Controllers\Api\AuthApiController::class, 'user_list']);
    Route::post('ageVerification', [App\Http\Controllers\Api\AuthApiController::class, 'ageVerification']);

});
