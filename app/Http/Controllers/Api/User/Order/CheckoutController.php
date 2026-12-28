<?php

namespace App\Http\Controllers\Api\User\Order;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Cart\GetSessionUrlRequest;
use App\Http\Requests\Api\Cart\StoreCartRequest;


use App\Http\Resources\CartSummaryResource;
use App\Services\CheckoutService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{

    public function __construct(private CheckoutService $checkout) {}


    public function checkoutSummary(StoreCartRequest $request)
    {
        $cart = $this->checkout->summary($request->validated('cart_id'));
        return new CartSummaryResource($cart);
    }
    public function getSessionUrl(GetSessionUrlRequest $request)
    {
        // $data = $request->validated();
        // $data['user_id'] = auth('api')->id();
        return response()->json([
            'url' => $this->checkout->createSession(auth('api')->id(),$request->validated('address_id'),$request->validated('gift_card')),
        ]);
    }


}
