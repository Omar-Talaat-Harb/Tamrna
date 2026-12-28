<?php

namespace App\Http\Controllers\Api\User\Payment;

use App\Http\Controllers\Controller;

use App\Services\PaymentService;
use Illuminate\Http\Request;
use Stripe\Webhook;

class StripeWebhookController extends Controller
{

public function __construct(private PaymentService $payment) {}
    public function __invoke(Request $request)
    {

        try {
            $event = Webhook::constructEvent(
                $request->getContent(),
                $request->header('Stripe-Signature'),
                config('services.stripe.webhook_secret')
            );
        } catch (\Exception $e) {
            return response()->json(['message' => 'Invalid signature'], 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;

            if ($session->payment_status === 'paid') {
                //$this->fulfill($session);
                if (($session->metadata->type ?? null) === 'gift_card') {
                    $this->payment->activateGiftCard($session);
                } else {
                    $this->payment->markOrderPaid($session);
                }
        }

        }
        return response()->json(['received' => true]);
    }

    // private function fulfill($session): void
    // {

    //     if (Order::where('stripe_session_id', $session->id)->exists()) {
    //         return;
    //     }

    //     DB::transaction(function () use ($session) {
    //         //$cart = Cart::with('items.product')->findOrFail($session->metadata->cart_id);
    //        // $addressId = Address::whereKey($session->metadata->address_id ?? null)
    //             // ->where('user_id', $cart->user_id)
    //             // ->value('id');
    //             $order = Order::with('items.product')->findOrFail($session->metadata->order_id);
    //             $order->update([
    //                 'status'  => 'paid',
    //                 'stripe_session_id' => $session->id
    //             ]);
    //         // $order = Order::create([
    //         //     'user_id' => $cart->user_id,
    //         //     'address_id' =>$addressId,
    //         //     'total'   => $session->amount_total / 100,
    //         //     'status'  => 'paid',
    //         //     'stripe_session_id' => $session->id,
    //         // ]);

    //         // foreach ($cart->items as $item) {
    //         //     $order->items()->create([
    //         //         'product_id' => $item->product_id,
    //         //         'name'       => $item->product->title,
    //         //         'price'      => $item->product->price,
    //         //         'quantity'   => $item->quantity,
    //         //     ]);
    //         foreach ($order->items as $item){
    //             $item->product->decrement('stock', $item->quantity);
    //         }

    //         // $cart->items()->delete();
    //     });
    // }
}

