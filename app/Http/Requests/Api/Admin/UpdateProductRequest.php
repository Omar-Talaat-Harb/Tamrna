<?php

namespace App\Http\Requests\Api\Admin;

use App\Http\Requests\ApiMasterRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends ApiMasterRequest
{

    public function rules(): array
    {
        $product = $this->route('product');

        $rules = [
            'image'=>['nullable','image','mimes:jpg,jpeg,png,webp'],
            'price'=>['sometimes','numeric','min:1'],
            'category_id' => ['sometimes','numeric','exists:categories,id'],
            'stock'=>['sometimes','numeric','min:1'],
            'is_active' => ['sometimes','boolean'],
        ];

        foreach (config('translatable.locales') as $locale) {
            $rules["$locale.title"] = ['sometimes', 'string', 'max:255',
             Rule::unique('product_translations', 'title')
                    ->where('locale', $locale)
                    ->ignore($product?->id, 'product_id'),];
            $rules["$locale.description"] = ['nullable', 'string', 'max:2000'];
        }

        return $rules;
    }
}
