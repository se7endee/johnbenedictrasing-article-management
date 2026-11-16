<?php

use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\Portal";

Route::group([
    'as' => "portal.",
    'namespace' => $namespace,
    'prefix' => "portal",
    'middleware' => ["web"]
], function () {
    Route::get('/', ['as' => 'home', 'uses' => 'MainController@index']);
    Route::get('about', ['as' => 'about', 'uses' => 'MainController@about']);
    Route::get('contact', ['as' => 'contact', 'uses' => 'MainController@contact']);

    Route::get('login', ['as' => 'login', 'uses' => 'LoginController@index']);
    Route::get('register', ['as' => 'register', 'uses' => 'RegisterController@index']);
    Route::get('dashboard', ['as' => 'dashboard', 'uses' => 'DashboardController@index']);

    Route::get('articles/featured', ['as' => 'featured', 'uses' => 'MainController@featured']);
    Route::get('articles/trending', ['as' => 'trending', 'uses' => 'MainController@trending']);
});
