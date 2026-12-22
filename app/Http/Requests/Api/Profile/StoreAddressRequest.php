<?php

namespace App\Http\Requests\Api\Profile;

use App\Http\Requests\ApiMasterRequest;

class StoreAddressRequest extends ApiMasterRequest
{

    public function rules(): array
    {
        return [
            'label'      => ['nullable','string','max:50'],
            'city'       => ['required','string','max:100'],
            'street'     => ['required','string','max:255'],
            'is_default' => ['boolean'],
        ];
    }
}
