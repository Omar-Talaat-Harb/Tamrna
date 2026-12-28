<?php


use App\Http\Controllers\Api\Cart\CartController;
use App\Http\Controllers\Api\User\Order\CheckoutController;
use App\Http\Controllers\Api\User\Payment\StripeWebhookController;
use Illuminate\Support\Facades\Route;


Route::post('/stripe/webhook', StripeWebhookController::class);
Route::middleware( ['auth:api', 'token.version','role'])->group(function(){
    Route::get('/cart', [CartController::class, 'show'])->name('carts.index');
    Route::post('/cart/items', [CartController::class, 'add'])->name('carts.store');
    Route::patch('/cart/items/{item}', [CartController::class, 'update'])->name('carts.update');
    Route::delete('/cart/items/{item}', [CartController::class, 'remove'])->name('carts.destroy');
    //temporary
    Route::post('/checkout-summary',[CheckoutController::class,'checkoutSummary'])->name('checkout.summary');
    Route::post('/checkout', [CheckoutController::class, 'getSessionUrl'])->name('checkout');
    //Route::post('/stripe/webhook', StripeWebhookController::class);
});
