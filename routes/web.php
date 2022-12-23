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
		Route::get('brand/search', [App\Http\Controllers\BrandController::class, 'search'])->name('brand.search');
		Route::resource('category', App\Http\Controllers\CategoryController::class)->except(['show']);
		Route::get('category/search',[App\Http\Controllers\CategoryController::class, 'search'])->name('category.search');
		Route::resource('stores', App\Http\Controllers\StoreController::class);
	});
	
});

// -------------------------------- Ajax Route Start --------------------------------

Route::post('get-state-by-city', [App\Http\Controllers\AjaxController::class, 'GetCityByState'])->name('get-state-by-city');
Route::post('get-city-by-pincode', [App\Http\Controllers\AjaxController::class, 'GetPincodeByCity'])->name('get-city-by-pincode');
	 
   


