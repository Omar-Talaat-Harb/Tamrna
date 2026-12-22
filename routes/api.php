<?php

use App\Http\Controllers\Api\Admin\CategoryController;
use App\Http\Controllers\Api\Admin\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;





// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::apiResource('categories', CategoryController::class);
Route::apiResource('products', ProductController::class);


require __DIR__.'/auth.php';
require __DIR__.'/profile.php';
require __DIR__.'/cart.php';
require __DIR__.'/giftCard.php';
require __DIR__.'/admin.php';
