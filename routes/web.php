<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\GoogleAuthController;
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

//Route::get('/', function () {
//    return view('/layouts/beranda');
//});

Route::get('/', 'HomeController@index')->name('home');
Route::get('/logout', 'HomeController@logout')->name('logout');

Route::get('/HomeSekolah', 'HomeController@indexSekolah')->name('site.sekolah');
Route::get('/HomeCabdis', 'HomeController@indexCabdis')->name('site.cabdis');
Route::get('/HomeKadis', 'HomeController@indexKadis')->name('site.kadis');
Route::get('/HomePengawas', 'HomeController@indexPengawas')->name('site.pengawas');
Route::get('/HomeDeveloper', 'HomeController@indexDeveloper')->name('site.developer');

//prima
Route::get('prima/ListPerson', 'PersonController@index')->name('ListPerson');
Route::get('prima/createperson', 'PersonController@create')->name('create');
Route::get('prima/show/{id}', 'PersonController@show')->name('show');
Route::post('prima/store', 'PersonController@store')->name('prima.store');
//Route::post('/person/compare', [PersonController::class, 'compare'])->name('person.compare');
Route::get('prima/compare', 'PersonController@compare')->name('person.compare');


Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
