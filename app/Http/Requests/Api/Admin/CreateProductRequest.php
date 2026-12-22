<?php

namespace App\Http\Requests\Api\Admin;

use App\Http\Requests\ApiMasterRequest;
use Illuminate\Validation\Rule;

class CreateProductRequest extends ApiMasterRequest
{

    public function rules(): array
    {
        $product = $this->route('product');


        $rules = [
            'image'=>['nullable','image','mimes:jpg,jpeg,png,webp'],
            'price'=>['required','numeric','min:1'],
            'category_id' => ['required','numeric','exists:categories,id'],
            'stock'=>['required','numeric','min:1'],
            'is_active' => ['sometimes','boolean'],
        ];

        foreach (config('translatable.locales') as $locale) {
            $rules["$locale.title"] = ['required', 'string', 'max:255',
             Rule::unique('product_translations', 'title')
                    ->where('locale', $locale)];
            $rules["$locale.description"] = ['nullable', 'string', 'max:2000'];
        }

        return $rules;
    }
}
