<?php

namespace App\Jobs;

use App\Models\GiftCard;
use App\Models\Order;
use App\Models\PaymentSession;
use App\Models\Product;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Stripe\StripeClient;


class CheckSessionExpieTime implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public Order $order){}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $stripe = new StripeClient(config('services.stripe.secret_key'));

        $paymentSession = PaymentSession::where('order_id', $this->order->id)
            ->where('status', 'active')
            ->first();

        if (! $paymentSession) {
            return; // already completed/expired
        }

    
  
    $stripe->checkout->sessions->expire($paymentSession->stripe_session_id);
    DB::transaction(function () use ($paymentSession) {
        $order = Order::with('items')->lockForUpdate()
        ->findOrFail($this->order->id);

        if ($order->status !== 'pending') {
            return;
        }
        $order->state()->cancelled();

        // foreach ($order->items as $item) {
        //     $product = Product::whereKey($item->product_id)->lockForUpdate()->first();
        //     $product->increment('stock', $item->quantity);
        //     $product->decrement('reserved_stock', $item->quantity);
        // }

        // $order->update(['status' => 'cancelled']); 
        $paymentSession->update(['status' => 'expired']);
        $gift_card = GiftCard::whereKey($order->gift_card_id)
        ->update(['status'=>'active']);
    });

    //$stripe->checkout->sessions->expire($paymentSession->stripe_session_id);
    }
}




