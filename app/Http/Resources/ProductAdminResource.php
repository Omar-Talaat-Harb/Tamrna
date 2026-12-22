<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductAdminResource extends JsonResource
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
           'category_id' => $this->category_id,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'price' => $this->price,
            'stock' => $this->stock,
            'is_active' => $this->is_active,
            'translations' => $this->whenLoaded('translations', fn () =>
                $this->translations->mapWithKeys(fn ($t) => [
                    $t->locale => [
                        'title' => $t->title,
                        'description' => $t->description,
                    ],
                ])
            ),
        ];
    }
}
