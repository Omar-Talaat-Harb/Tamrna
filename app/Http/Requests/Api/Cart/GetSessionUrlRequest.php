<?php

namespace App\Http\Requests\Api\Cart;

use App\Http\Requests\ApiMasterRequest;
use Illuminate\Validation\Rule;

class GetSessionUrlRequest extends ApiMasterRequest
{

    public function rules(): array
    {
        return [
            'address_id' => [
                'required',
                Rule::exists('addresses', 'id')->where('user_id', auth('api')->id()),
            ],
            'gift_card' => ['sometimes','string']
        ];
    }
}

