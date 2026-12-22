<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartSummaryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
         return[
            'id' => $this->id,
            'user-id' => $this->user_id,
            'items' => $this->whenLoaded('items', fn () => $this->items->map(fn ($item) => [
            'id' => $item->id,
            'product_id' => $item->product_id,
            'title' => $item->product?->title,
            'description' => $item->product?->description,
            'image' => $item->product?->image,
            'quantity' => $item->quantity,
            'unit-price' => $item->product?->price,
            'total-price' => round($item->product?->price * $item->quantity, 2),

        ])),
        ];
    }
}
