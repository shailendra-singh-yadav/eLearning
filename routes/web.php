<?php

 

use Illuminate\Support\Facades\Route;

 
/*
|--------------------------------------------------------------------------
| Web Home Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web home page for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [App\Http\Controllers\Web\HomeController::class, 'index']);
Route::get('contact-us', [App\Http\Controllers\Web\HomeController::class, 'contactUs'])->name('contact-us');
Route::get('about-us', [App\Http\Controllers\Web\HomeController::class, 'aboutUs'])->name('about-us');
Route::get('courses', [App\Http\Controllers\Web\HomeController::class, 'courseCategories'])->name('courses');
Route::get('team', [App\Http\Controllers\Web\HomeController::class, 'ourTeam'])->name('team');
Route::get('testimonial', [App\Http\Controllers\Web\HomeController::class, 'ourTestimonial'])->name('testimonial');
Route::get('page-not-foud', [App\Http\Controllers\Web\HomeController::class, 'pageNotFound'])->name('page-not-foud');

/*
|--------------------------------------------------------------------------
| Admin Routes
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


Route::group(['prefix'=>'admin'],function(){
    Auth::routes(['register' => true,]);
});

//Auth::routes();
Route::group(['prefix'=>'admin','middleware' => []],function(){

    	Route::get('/home', [App\Http\Controllers\Admin\HomeController::class, 'index'])->name('home');

		Route::group(['middleware' => ['auth']], function() {
			Route::resource('user', App\Http\Controllers\UserController::class)->except(['show']);
			Route::resource('roles', App\Http\Controllers\RoleController::class);
			Route::resource('permissions', App\Http\Controllers\PermissionController::class);
			Route::resource('brand', App\Http\Controllers\BrandController::class);
			Route::resource('category', App\Http\Controllers\Admin\CategoryController::class)->except(['show']);
			Route::resource('subcategory', App\Http\Controllers\Admin\SubcategoryController::class)->except(['show']);
			
			Route::resource('stores', App\Http\Controllers\Admin\StoreController::class);
		});
});

// -------------------------------- Ajax Route Start --------------------------------

Route::post('get-state-by-city', [App\Http\Controllers\AjaxController::class, 'GetCityByState'])->name('get-state-by-city');
Route::post('get-city-by-pincode', [App\Http\Controllers\AjaxController::class, 'GetPincodeByCity'])->name('get-city-by-pincode');
	 
   


