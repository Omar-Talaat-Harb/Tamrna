<?php

namespace App\Http\Requests\Api\Cart;

use App\Http\Requests\ApiMasterRequest;


class AddCartItemsRequest extends ApiMasterRequest
{
    public function rules(): array
    {
        return [
            'product_id' => ['required','exists:products,id'],
            'quantity'   => ['required','numeric','min:1'],
        ];
    }
}
