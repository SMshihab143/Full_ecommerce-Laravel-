<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\SizeController;
use App\Http\Controllers\ColourController;
use App\Http\Middleware\AdminAuth;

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
//Frontend
Route::get('/', function () {
    return view('frontend.welcome');
});

Route::get('/admins/login', [AdminController::class, 'login'])->name('admins.login');


Route::post('/admins/login', [AdminController::class, 'show_dashboard'])->name('admins.login.submit');


Route::get('/admins/dashboard', [SuperAdminController::class, 'dashboard'])->name('admins.dashboard');
Route::get('/logout', [SuperAdminController::class, 'logout'])->name('admins.logout');

//category
//Route::middleware('admin.auth')->group(function () {
Route::resource ('/categories',CategoryController::class);
Route::get('/categorystatus/{category}',[CategoryController::class,'change_status']);

Route::resource ('/sub-categories',SubCategoryController::class);
Route::get('/subcategorystatus/{subcategory}',[SubCategoryController::class,'change_status']);
//});

Route::resource ('/brands',BrandController::class);
Route::get('/brandstatus/{brand}',[BrandController::class,'change_status']);

Route::resource ('/units',UnitController::class);
Route::get('/unitstatus/{unit}',[UnitController::class,'change_status']);

Route::resource ('/sizes',SizeController::class);
Route::get('/sizestatus/{size}',[SizeController::class,'change_status']);

Route::resource ('/colours',ColourController::class);
Route::get('/colourstatus/{colour}',[ColourController::class,'change_status']);
