<?php

namespace App\Http\Requests\Api\Cart;

use App\Http\Requests\ApiMasterRequest;


class UpdateCartItemsRequest extends ApiMasterRequest
{
    public function rules(): array
    {
        return [
            'quantity'   => ['required','integer','min:1'],
        ];
    }
}
