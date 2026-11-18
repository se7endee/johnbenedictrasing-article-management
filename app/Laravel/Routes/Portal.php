<?php

use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\Portal";

Route::group([
    'as' => "portal.",
    'namespace' => $namespace,
    'prefix' => "admin",
    'middleware' => ["web"]
], function () {
    include_once app_path('Laravel/Routes/Portal/Auth.php');

    Route::group([
        'middleware' => ["portal.auth"]
    ], function () {
        Route::get('about', ['as' => 'about', 'uses' => 'AboutController']);
        Route::get('contact', ['as' => 'contact', 'uses' => 'ContactController']);
        Route::get('/', ['as' => 'dashboard', 'uses' => 'DashboardController']);

        Route::post('logout', ['as' => 'logout', 'uses' => 'AuthenticationController@logout']);

         include_once app_path('Laravel/Routes/Portal/AccountManagement.php');
    });
});
