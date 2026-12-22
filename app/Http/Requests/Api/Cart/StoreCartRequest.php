<?php

namespace App\Http\Requests\Api\Cart;

use App\Http\Requests\ApiMasterRequest;
use Illuminate\Validation\Rule;

class StoreCartRequest extends ApiMasterRequest
{

    public function rules(): array
    {
        return [
            'cart_id' => [
                'required',
                Rule::exists('carts', 'id')->where('user_id', auth('api')->id()),
            ],
        ];
    }
}
