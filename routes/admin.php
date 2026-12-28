<?php

use App\Http\Controllers\Api\Admin\BannerController;
use App\Http\Controllers\Api\Admin\HomeController;
use App\Http\Controllers\Api\Admin\OrderContrpller;
use App\Http\Controllers\Api\Admin\RoleController;
use Illuminate\Support\Facades\Route;


Route::middleware( ['auth:api', 'token.version','role'])->group(function(){
    Route::apiResource('roles', RoleController::class);
    Route::get('/home',[HomeController::class, 'index'])->name('admin.index');
    Route::apiResource('banners',BannerController::class);

});

    Route::get('/export',[HomeController::class, 'export']);
    Route::apiResource('orders',OrderContrpller::class);