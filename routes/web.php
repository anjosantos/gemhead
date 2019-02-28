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

Route::get('/', 'PagesController@getLanding')->name('home');
Route::get('/how-it-works', 'PagesController@getHowitworks')->name('howitworks.show');
Route::get('/about', 'PagesController@getAbout')->name('about.show');
Route::get('/terms', 'PagesController@getTerms')->name('terms.show');
Route::get('/privacy-policy', 'PagesController@getDataprivacy')->name('privacy.show');
Route::get('/listing/all', 'ListingsController@getAll')->name('listing.all');
Route::get('/listing/category/{cid}', 'ListingsController@getAllCategory')->name('listing.category');
Route::get('/login', 'PagesController@getLogin');
Route::get('/register', 'PagesController@getRegister');
Route::get('/error', 'PagesController@getError');
Route::get('/testauth', 'PagesController@getTestAuth');
Route::post('/testauth', 'PagesController@authenticateTestAuth')->name('testauth');
Route::get('/random', 'PagesController@getRandom');

Route::post('/register/submit', 'UsersController@create')->name('register.submit');
Route::get('/verifyemail/{token}', 'Auth\RegisterController@verify');
Route::get('/updateemail/{token}', 'Auth\RegisterController@updateemail');

Route::resource('location', 'LocationsController');
Route::resource('category', 'CategoriesController');
Route::get('/category/addattribute/{cid}/{aid}','CategoriesController@addAttribute')->name('category.addattribute');
Route::get('/category/removeattribute/{cid}/{aid}','CategoriesController@removeAttribute')->name('category.removeattribute');
Route::resource('attribute', 'AttributesController');
Route::resource('attributevalue', 'AttributeValuesController');
Route::resource('listing', 'ListingsController');
Route::get('/listing/{country}/getprovincescities','ListingsController@getProvincesCities');
Route::post('/listing/{country}/getprovinces','ListingsController@getProvinces');
Route::post('/listing/{country}/{province}/getcities','ListingsController@getCities');
Route::post('/listing/getcategories/{category}','ListingsController@getCategories');
Route::get('/listing/{lid}/edit/removeimage','ListingsController@removeImage')->name('listing.removeimage');
Route::get('/listing/activate/{lid}','ListingsController@activate')->name('listing.activate');
Route::get('/listing/deactivate/{lid}','ListingsController@deactivate')->name('listing.deactivate');
Route::get('/listing/delete/{lid}','ListingsController@delete')->name('listing.delete');
Route::get('/listing/activate/admin/{lid}','ListingsController@activateAdmin')->name('listing.admin.activate');
Route::get('/listing/deactivate/admin/{lid}','ListingsController@deactivateAdmin')->name('listing.admin.deactivate');
Route::get('/listing/delete/admin/{lid}','ListingsController@deleteAdmin')->name('listing.admin.delete');

Route::resource('message', 'MessagesController');
Route::get('/message/sendmessage/{rid}/{lid}','MessagesController@sendMessage');
Route::get('/message/sendmessage/guest/{rid}/{lid}','MessagesController@sendMessageFromGuest')->name('message.create');
Route::get('/message/conversation/{rid}/{lid}','MessagesController@conversation');
Route::get('/message/getmessages/{rid}/{lid}','MessagesController@getMessages');
Route::get('/message/getmessagescount/{uid}','MessagesController@getAllMessagesCount');
Route::get('/message/getmessagescount/{uid}/{lid}','MessagesController@getMessagesCount');
Route::get('/message/getmessagescards/{uid}','MessagesController@getMessagesCards');
Route::get('/message/getmessagesguest/{uid}','MessagesController@getMessagesGuest');

Route::resource('/users', 'UsersController');
Route::post('/users/updateemail/{user}','UsersController@updateEmail');
Route::get('/gemhead/{uid}','UsersController@getGemhead')->name('user.show');
Route::get('/settings/changepassword', 'SettingsController@getChangePassword')->name('settings.changepassword');
Route::post('/settings/changepassword/submit','SettingsController@updatePassword');
Route::resource('settings', 'SettingsController');

Route::post('/login/checklogin', 'LoginController@checkLogin');
Route::get('/login/successlogin', 'LoginController@successLogin')->name('login.success');
Route::get('/logout', 'LoginController@logout');


#Route::resource('/users', 'UsersController'); to import all routes for users (create, show, update, destroy, edit)
Auth::routes();


