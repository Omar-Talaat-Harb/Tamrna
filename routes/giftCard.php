<?php
use App\Http\Controllers\Api\GiftCard\GiftCardController;
use Illuminate\Support\Facades\Route;



Route::middleware(['auth:api','role'])->group(function () {
    Route::post('/gift-cards', [GiftCardController::class, 'store'])->name('giftcards.store');
    Route::get('/gift-cards/{giftCard}', [GiftCardController::class, 'show'])->name('giftcards.show');
    Route::post('/gift-cards/check', [GiftCardController::class, 'check'])->name('giftcards.check');
});
