<?php

namespace App\Http\Controllers\Api\Order;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Cart\GetSessionUrlRequest;
use App\Http\Requests\Api\Cart\StoreCartRequest;
// use App\Models\Order;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\DB;

use App\Http\Resources\CartSummaryResource;
use App\Services\CheckoutService;
use Illuminate\Http\Request;

//use Stripe\StripeClient;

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

///////////////////////////////
        //  $order = DB::transaction(function () use ($cart, $data, $userId) {
        //     $total = $cart->items->sum(fn ($i) => $i->product->price * $i->quantity);

        //     $order = Order::where('user_id', $userId)
        //         ->where('status', 'pending')
        //         ->lockForUpdate()
        //         ->first();

        //     if ($order) {
        //         $order->items()->delete();
        //         $order->update([
        //             'address_id' => $data['address_id'],
        //             'total'      => $total,
        //         ]);
        //     } else {
        //         $order = Order::create([
        //             'user_id'    => $userId,
        //             'address_id' => $data['address_id'],
        //             'status'     => 'pending',
        //             'total'      => $total,
        //         ]);
        //     }

        //     foreach ($cart->items as $item) {
        //         $order->items()->create([
        //             'product_id' => $item->product_id,
        //             'name'       => $item->product->title ?: 'Product #' . $item->product_id,
        //             'price'      => $item->product->price,
        //             'quantity'   => $item->quantity,
        //         ]);
        //     }

        //     return $order->load('items');
        // });

}
