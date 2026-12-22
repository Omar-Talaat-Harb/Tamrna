<?php

// use App\Http\Controllers\Api\Admin\RolesController;
// use App\Http\Controllers\Api\Admin\UsersController;
use App\Http\Controllers\Api\Auth\AuthController;
// use App\Http\Controllers\Api\Profile\ProfileController;
use Illuminate\Support\Facades\Route;




Route::group(
  ['prefix' => 'auth'],function()
  {
    Route::post('login',[AuthController::class , 'login']);
    Route::post('register',[AuthController::class , 'register']);
    Route::post('/forgot-password/send-otp', [AuthController::class, 'forgotPassword']);
    Route::post('/forgot-password/verify-otp', [AuthController::class, 'verifyOtp']);
    Route::post('/reset-password',  [AuthController::class, 'resetPassword']);
    Route::post('verify-user-email',[AuthController::class,'verifyUserEmail']);
    Route::post('resend-email-verification-otp',[AuthController::class,'resendEmailVerificationOtp']);

  }
);




