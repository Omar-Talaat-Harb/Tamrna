<?php

namespace App\Http\Requests\Api\Admin;

use App\Http\Requests\ApiMasterRequest;


class CreateOrderRequest extends ApiMasterRequest
{

    public function rules(): array
    {
        return [
            'user_id' => ['required','numeric','exists:users,id'],
            'product_id'=>['required','numeric','exists:products,id'],
            'gift_card_id' =>['sometimes','exists:gift_cards,id'],
            'address_id' => ['required','string','exists:addresses,id'],

        ];
    }
}
