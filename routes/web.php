<?php

 

use Illuminate\Support\Facades\Route;

 

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

 


Route::get('admin/', function () {
    return redirect(route('login'));
});

 

<<<<<<< HEAD

//Route::post('logout', 'Auth\LoginController@logout')->name('logout');

 
=======
//Route::post('logout', 'Auth\LoginController@logout')->name('logout');
>>>>>>> ec915d28e45271f9a702e80185e7a6165f5de4e2


Route::group(['prefix'=>'admin'],function(){
    Auth::routes(['register' => true,]);
});

 

//Auth::routes();
Route::group(['prefix'=>'admin','middleware' => []],function(){
<<<<<<< HEAD

    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


// ------- Brand Route ----------//
    Route::group(['middleware' => ['auth']], function() {
        Route::resource('brand', App\Http\Controllers\BrandController::class);
    });

});
=======
	 
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
	
	Route::group(['prefix' => 'user',  'middleware' => ['auth']], function(){
		Route::get('/list', [App\Http\Controllers\UserController::class, 'index'])->name('user-list');
		Route::get('/create', [App\Http\Controllers\UserController::class, 'create'])->name('user-create');
	});
	
	Route::group(['middleware' => ['auth']], function() {
		Route::resource('user', App\Http\Controllers\UserController::class);
	});
	
	Route::group(['middleware' => ['auth']], function() {
		Route::resource('roles', App\Http\Controllers\RoleController::class);
	});
	
});
>>>>>>> ec915d28e45271f9a702e80185e7a6165f5de4e2
