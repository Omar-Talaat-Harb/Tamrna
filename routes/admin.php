<?php

use App\Http\Controllers\Api\Admin\Dashboard\BannerController;
use App\Http\Controllers\Api\Admin\Dashboard\HomeController;
use App\Http\Controllers\Api\Admin\Dashboard\OrderContrpller;
use App\Http\Controllers\Api\Admin\Dashboard\RoleController;
use Illuminate\Support\Facades\Route;


Route::middleware( ['auth:api', 'token.version','role'])->group(function(){
    Route::apiResource('roles', RoleController::class);
    Route::get('/home',[HomeController::class, 'index'])->name('admin.index');
    Route::apiResource('banners',BannerController::class);
    Route::apiResource('orders',OrderContrpller::class);

});

    Route::get('/export',[HomeController::class, 'export']);