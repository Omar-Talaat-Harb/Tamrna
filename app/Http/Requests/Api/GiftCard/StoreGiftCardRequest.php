<?php

namespace App\Http\Requests\Api\GiftCard;

use App\Http\Requests\ApiMasterRequest;


class StoreGiftCardRequest extends ApiMasterRequest
{

    public function rules(): array
    {
        $phone = ['required', 'regex:/^01[0125][0-9]{8}$/'];

        return [
            'sender_name'     => ['required', 'string', 'max:100'],
            'sender_phone'    => $phone,
            'recipient_name'  => ['required', 'string', 'max:100'],
            'recipient_phone' => $phone,
            'amount'          => ['required', 'numeric', 'min:10', 'max:10000'],
        ];

    }
}
