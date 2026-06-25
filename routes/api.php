<?php

use App\Http\Controllers\Front\CategoryController;
use App\Http\Controllers\Front\ContactController;
use App\Http\Controllers\Front\CurrencyController;
use App\Http\Controllers\Front\HomePageController;
use App\Http\Controllers\Front\JoinUsController;
use App\Http\Controllers\Front\PageController;
use App\Http\Controllers\Front\PhoneCountryCodeController;
use App\Http\Controllers\Front\ProductController;
use App\Http\Controllers\Front\SearchController;
use App\Http\Controllers\Front\SettingController;
use App\Http\Controllers\Front\VendorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\Front\AuthController;
use \App\Http\Controllers\Front\FavoriteController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
#auth route
Route::group(['prefix' => 'auth'], function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);
});
#currecny route
Route::group(['prefix' => 'currencies'], function () {
    Route::get('/', [CurrencyController::class, 'index']);
});
#get general setting api
Route::get('general-settings',[SettingController::class,'index']);
#get pages api
Route::group(['prefix' => 'pages'], function () {
    Route::get('/',[PageController::class,'index']);
    #get page details
    Route::get('{key}',[PageController::class,'show']);
});
Route::get('our-services',[PageController::class,'ourServices']);
#phone_country_code api
Route::get('phone-country-code',[PhoneCountryCodeController::class, 'index']);
#categories route
Route::get('categories', [CategoryController::class, 'index']);
#get category details
Route::get('categories/{id}/details', [CategoryController::class, 'show']);
#homepage api
Route::get('homepage',[HomepageController::class,'index']);
#product details
Route::get('products/{id}/details',[ProductController::class,'show']);
Route::group(['prefix' => 'our-partners'],function(){
    #get designers
    Route::get('/designers',[VendorController::class,'index']);
    #profile api
    Route::get('/designers/{id}/profile',[VendorController::class,'profile']);
    #search product in vendor
    Route::get('designers/{id}/search/products',[VendorController::class,'searchProducts']);
});
#contact us api
Route::post('contact-us',[ContactController::class,'store']);
#get colors
Route::get('colors',[\App\Http\Controllers\Front\AttributeOptionController::class,'colors']);
#get sizes
Route::get('sizes',[\App\Http\Controllers\Front\AttributeOptionController::class,'sizes']);
#dress size
Route::get('dress-sizes',[\App\Http\Controllers\Front\AttributeOptionController::class,'dressSizes']);
#product search
Route::get('products/search',[SearchController::class,'search']);
#join us api
Route::post('join-us',[JoinUsController::class,'store']);
#auth route
Route::group(['middleware' => 'auth:sanctum'], function () {
   #logout route
   Route::post('auth/logout', [AuthController::class, 'logout']);
   #profile route
   Route::get('auth/profile',[AuthController::class, 'profile']);
   #chnage password api
   Route::post('change-password',[AuthController::class, 'changePassword']);
    #fav route api
    Route::group(['prefix' => 'favorites'],function(){
        #toggle product in fav
        Route::post('toggle', [FavoriteController::class, 'toggle']);
        #get fav list
        Route::get('/', [FavoriteController::class, 'index']);
    });
    #cart route api
    Route::group(['prefix' => 'cart'],function(){
        #toggle product in cart
        Route::post('/', [\App\Http\Controllers\Front\CartController::class, 'store']);
        #get cart list
        Route::get('/', [\App\Http\Controllers\Front\CartController::class, 'index']);
        #delete product from cart
        Route::delete('/{item_id}', [\App\Http\Controllers\Front\CartController::class, 'destroy']);
    });
    #follow route api
    Route::post('vendor/{id}/follow',[\App\Http\Controllers\Front\VendorFollowController::class,'toggleFollow']);
    #get vendors api
    Route::group(['prefix' => 'our-partners'],function(){
        #search
        Route::get('search',[VendorController::class,'search']);
        #get followings
        Route::get('/followings',[VendorController::class,'followings']);
    });
});
