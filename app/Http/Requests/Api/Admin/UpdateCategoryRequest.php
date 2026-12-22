<?php

namespace App\Http\Requests\Api\Admin;

use App\Http\Requests\ApiMasterRequest;
use Illuminate\Validation\Rule;



class UpdateCategoryRequest extends ApiMasterRequest
{

    public function rules(): array
    {
        $category = $this->route('category');

        $rules = [
            'image' => ['sometimes', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        foreach (config('translatable.locales') as $locale) {
            $rules["$locale.title"] = ['sometimes', 'string', 'max:255',
             Rule::unique('category_translations', 'title')
                    ->where('locale', $locale)
                    ->ignore($category?->id, 'category_id'),];
            $rules["$locale.description"] = ['nullable', 'string', 'max:2000'];
        }

        return $rules;
    }
}
