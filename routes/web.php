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

 



//Route::post('logout', 'Auth\LoginController@logout')->name('logout');




Route::group(['prefix'=>'admin'],function(){
    Auth::routes(['register' => true,]);
});

 

//Auth::routes();
Route::group(['prefix'=>'admin','middleware' => []],function(){

  Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
        Route::group(['middleware' => ['auth']], function() {
		Route::resource('user', App\Http\Controllers\UserController::class)->except(['show']);
		Route::get('user/search', [App\Http\Controllers\UserController::class, 'search'])->name('user.search');
		Route::resource('roles', App\Http\Controllers\RoleController::class);
		Route::resource('permissions', App\Http\Controllers\PermissionController::class);
		Route::resource('brand', App\Http\Controllers\BrandController::class);
		Route::resource('categories', App\Http\Controllers\CategoriesController::class);

		Route::resource('categorie', App\Http\Controllers\CategorieController::class);
		Route::resource('stores', App\Http\Controllers\StoreController::class);
	});
	
});

	 
   


