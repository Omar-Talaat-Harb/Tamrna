<?php

namespace App\States\Order;

use App\Models\Product;

class PendingState extends OrderState
{
    public function paid(string $sessionId)
    {
        $this->order->update([
            'status' => 'paid',
            'cart_id' => null,
            'stripe_session_id' => $sessionId,
            ]);

        foreach ($this->order->items as $item) {
            Product::whereKey($item->product_id)->decrement('reserved_stock', $item->quantity);
        }
    }

    public function cancelled()
    {
        $this->order->update(['status' => 'cancelled']);

        foreach ($this->order->items as $item) {
            $product = Product::whereKey($item->product_id)->lockForUpdate()->first();
            $product->increment('stock', $item->quantity);
            $product->decrement('reserved_stock', $item->quantity);
        }
    }
}