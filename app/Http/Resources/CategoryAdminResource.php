<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryAdminResource extends JsonResource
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
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'translations' => $this->whenLoaded('translations', fn () =>
                $this->translations->mapWithKeys(fn ($t) => [
                    $t->locale => [
                        'title' => $t->title,
                        'description' => $t->description,
                    ],
                ]),
            
            ),
            'products_count' => $this->whenCounted('products'),
            'category'
            //'products' => ProductResource::collection($this->whenLoaded('products')),
        ];
    }
}
