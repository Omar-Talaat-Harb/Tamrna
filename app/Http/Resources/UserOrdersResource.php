<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserOrdersResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
             'id' => $this->id,
            'user-id' => $this->user_id,
            "address_id" =>$this->address_id ,
            "total" => $this->total,
            "status" => $this->status,
            'items' => $this->whenLoaded('items', fn () => $this->items->map(fn ($item) => [
            'id' => $item->id,
            'order_id' => $item->order_id,
            'product_id' => $item->product_id,
            'title' => $item->product?->title,
            'description' => $item->product?->description,
            'image' => $item->product?->image,
            'price' => $item->price,
            'quantity' => $item->quantity,
        ])),
        ];
    }
}
