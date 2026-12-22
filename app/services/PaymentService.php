<?php

namespace App\Services;


use App\Models\Cart;
use App\Models\GiftCard;
use App\Models\Order;
use App\Models\PaymentSession;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function markOrderPaid($session): void
    {
        if (Order::where('stripe_session_id', $session->id)->exists()) {
            return;
        }
    
        
        DB::transaction(function () use ($session) {
            $order = Order::with('items.product')
                ->lockForUpdate()
                ->findOrFail($session->metadata->order_id);
            
            if ($order->status !== 'pending') {
                return;
            }

            // $order->update([
            //     'cart_id' => null,
            //     'status' => 'paid',
            //     'stripe_session_id' => $session->id,
            // ]);
            $order->state()->paid($session->id);
            PaymentSession::where('stripe_session_id',$session->id)
            ->update([
                'status'=>'completed'
            ]);

            // foreach ($order->items as $item) {
            //     $item->product->decrement('reserved_stock', $item->quantity);
            // }
            Cart::wherekey($session->metadata->cart_id)->delete();

        });

        //   
        // DB::transaction(function () use ($session) {

        //         $order = Order::with('items.product')->findOrFail($session->metadata->order_id);
        //         $order->update([
        //             'status'  => 'paid',
        //             'stripe_session_id' => $session->id
        //         ]);

        //     foreach ($order->items as $item){
        //         $item->product->decrement('stock', $item->quantity);
        //     }

            // $cart->items()->delete();

        // DB::transaction(function () use ($session) {
        //     $order = Order::with('items.product')
        //         ->lockForUpdate()
        //         ->findOrFail($session->metadata->order_id);

        //     if ($order->status !== 'pending') {
        //         return;
        //     }

        //     $order->update([
        //         'status'            => 'paid',
        //         'stripe_session_id' => $session->id,
        //     ]);

        //     foreach ($order->items as $item) {
        //         $item->product->decrement('stock', $item->quantity);
        //     }

        //     Cart::where('user_id', $order->user_id)->first()?->items()->delete();
        // });
    }

    public function activateGiftCard($session): void
    {

        if (GiftCard::where('stripe_session_id', $session->id)->exists()) {
            return;
        }
        DB::transaction(function () use ($session) {
            $card = GiftCard::findOrFail($session->metadata->gift_card_id);

            if ($card->status !== 'pending') {
                return;
            }

            $card->update([
                'status' => 'active',
                'code'   => random_int(1000000000, 9999999999),
                'stripe_session_id' => $session->id
            ]);
        });
    }
}
