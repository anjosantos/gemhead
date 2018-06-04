<?php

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

Route::get('/', 'PagesController@getLanding');
Route::get('/home', 'PagesController@getHome');
Route::get('/login', 'PagesController@getLogin');
Route::get('/register', 'PagesController@getRegister');
Route::get('/location', 'LocationsController@getLocations');

Route::post('/register/submit', 'UsersController@create');

Route::post('/location/new/submit', 'LocationsController@submit');



Route::post('/login/checklogin', 'LoginController@checkLogin');
Route::get('/login/successlogin', 'LoginController@successLogin');
Route::get('/logout', 'LoginController@logout');

#Route::resource('/users', 'UsersController'); to import all routes for users (create, show, update, destroy, edit)