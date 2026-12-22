<?php

namespace App\Services;

use App\Jobs\CheckSessionExpieTime;
use App\Models\Cart;
use App\Models\Order;
use App\Models\PaymentSession;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

use Stripe\StripeClient;

class CheckoutService
{
    private StripeClient $stripe;

    public function __construct()
    {
        $this->stripe = new StripeClient(config('services.stripe.secret_key'));
    }

    public function createOrder(int $userId,int $addressId): Order
    {
        $cart=$this->checkCart($userId);
        return DB::transaction(function () use ($cart, $userId,$addressId) {
            $order = Order::updateOrCreate(
                ['user_id' => $userId, 
                'cart_id' => $cart->id,
                'status' => 'pending',
                'address_id' => $addressId,
                'total' => $cart->total(),
                ]
            );
            //dd($order);

            $order->items()->delete();

            foreach ($cart->items as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'name'       => $item->product->title,
                    'price'      => $item->product->price,
                    'quantity'   => $item->quantity,
                ]);
            }
            return $order; 
        });
    }


    public function checkCart(int $userId )
    {
        $cart = Cart::with('items.product')
        ->where('user_id', $userId)
        ->first();

        abort_if(! $cart || $cart->items->isEmpty(), 422, 'Cart is empty');

        foreach ($cart->items as $item) {
            abort_if(! $item->product->is_active, 422, "{$item->product->title} is no longer available");
            abort_unless($item->product->hasStock($item->quantity), 422, "{$item->product->title} is out of stock");
        }
        return $cart;
    }


    public function createSession(int $userId, int $addressId): string
    {

        $sessionUrl = PaymentSession::where('user_id',$userId)
                ->where('status','active')
                ->first();
            if($sessionUrl)
            {
                return $sessionUrl->session_url;
            }


        $order = DB::transaction(function () use ($userId,$addressId) {

            $order = $this->createOrder($userId,$addressId);
            $sessionUrl = PaymentSession::where('order_id',$order->id)
                ->where('status','active')
                ->first();
            if($sessionUrl)
            {
                return $sessionUrl->session_url;
            }

            foreach($order->items as $item)
            {
                $product = Product::whereKey($item['product_id'])
                ->lockForUpdate()
                ->first();
                $product->decrement('stock',$item['quantity']);
                $product->increment('reserved_stock',$item['quantity']);
            }
            return $order;

        });



        $session = $this->stripe->checkout->sessions->create([
            'mode' => 'payment',
            'line_items' => $order->items->map(fn ($item) => [
                'quantity' => $item->quantity,
                'price_data' => [
                    'currency' => 'usd',
                    'unit_amount' => (int) round($item->product->price * 100),
                    'product_data' => ['name' => $item->product->title],
                ],
            ])->values()->all(),
            'metadata' => [
                'cart_id' => $order->cart_id,
                'order_id'=> $order->id,
                'user_id' => $userId,
            ],
            'success_url' => 'https://example.com/success',
            'cancel_url' => 'https://example.com/cancel',
        ]);
        PaymentSession::create([
            'user_id'=> auth('api')->id(),
            'order_id'=>$order->id,
            'stripe_session_id'=>$session->id,
            'session_url'=>$session->url,
            'status'=>'active',
            'expired_at'=>now()->addMinutes(15)

        ]);
        CheckSessionExpieTime::dispatch($order)
        ->onQueue('order_payment')->delay(now()->addMinutes(1));
        return $session->url;
    }


    public function summary(int $cartId)
    {
        $cart = Cart::with('items.product.translations')
        ->where('id', $cartId)
        ->first();

        return $cart;
    }
}
