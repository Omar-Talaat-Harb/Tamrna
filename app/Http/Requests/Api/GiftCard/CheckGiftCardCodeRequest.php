<?php

namespace App\Http\Requests\Api\GiftCard;

use App\Http\Requests\ApiMasterRequest;

class CheckGiftCardCodeRequest extends ApiMasterRequest
{

    public function rules(): array
    {
        return [
            'code' => ['required', 'digits:10']
        ];
    }
}
