<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Product;

class CartService
{
    private function cart(int $userId): Cart
    {
        return Cart::firstOrCreate(['user_id' => $userId]);
    }

    public function get(int $userId): array
    {
        $cart = $this->cart($userId)->load('items.product');

        return ['items' => $cart->items, 'total' => $cart->total()];
    }

    public function add(int $userId, int $productId, int $quantity): void
    {
            $product = Product::active()->findOrFail($productId);
            $item = $this->cart($userId)->items()->firstOrNew(['product_id' => $product->id]);

            $newQty = ($item->quantity ?? 0) + $quantity;
            abort_unless($product->hasStock($newQty), 422, 'Not enough stock');

            $item->quantity = $newQty;
            $item->save();
        ;
    }

    public function update(int $userId, int $itemId, int $quantity): array
    {
        $item = $this->cart($userId)->items()->findOrFail($itemId);
        abort_unless($item->product->hasStock($quantity), 422, 'Not enough stock');

        $item->update(['quantity' => $quantity]);

        return $this->get($userId);
    }

    public function remove(int $userId, int $itemId): array
    {
        $this->cart($userId)->items()->findOrFail($itemId)->delete();

        return $this->get($userId);
    }
}
