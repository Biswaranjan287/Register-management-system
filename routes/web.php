<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Middleware\AuthMiddleware;
use Illuminate\Support\Facades\Route;

// home
Route::get('/', [RegisterController::class, 'index'])->name('index');

// country
Route::get('/country', [RegisterController::class, 'country'])->name('country');
Route::get('/get-countries', [RegisterController::class, 'getCountries'])->name('getCountries');
Route::post('/country', [RegisterController::class, 'storeCountry'])->name('storeCountry');

// state
Route::get('/state', [RegisterController::class, 'state'])->name('state');
Route::post('/store-state', [RegisterController::class, 'storeState'])->name('storeState');
Route::get('/get-states/{country_id}', [RegisterController::class, 'getStates'])->name('getStates');

// district
Route::get('/district', [RegisterController::class, 'district'])->name('district');
Route::post('/store-district', [RegisterController::class, 'storeDistrict'])->name('storeDistrict');
Route::get('/get-districts/{state_id}', [RegisterController::class, 'getDistricts'])->name('getDistricts');

// registration form
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');


// login
Route::get('/login', [AuthController::class, 'login']);
Route::post('/login_submit', [AuthController::class, 'login_submit']);

Route::middleware([AuthMiddleware::class])->group(function () {

    Route::get('/users', [RegisterController::class, 'showUsers'])->name('users');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

});