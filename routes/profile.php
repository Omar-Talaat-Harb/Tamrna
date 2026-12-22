<?php
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Profile\AddressController;
use App\Http\Controllers\Api\Profile\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware( ['auth:api', 'token.version','role'])->group(function(){
    Route::post('change-password',[ProfileController::class, 'changePassword'])->name('profile.changepassword');
    Route::post('auth/logout',[AuthController::class , 'logout']);
    Route::get('/auth/me',[ProfileController::class,'me'])->name('profile.me');
    Route::post('/auth/refresh',[AuthController::class,'refresh'])->withoutMiddleware('auth:api');
    // Route::put('/auth/update-user',[ProfileController::class,'updateUser'])->name('profile.update');
    // Route::post('/auth/update-profile',[ProfileController::class,'updateProfile']);
    Route::apiResource('addresses', AddressController::class);
    Route::get('/orders',[ProfileController::class,'getOrders'])->name('profile.orders');

});

