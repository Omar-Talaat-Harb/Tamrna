<?php

namespace App\Http\Requests\Api\Profile;

use App\Http\Requests\ApiMasterRequest;


class UpdateAddressRequest extends ApiMasterRequest
{

    public function rules(): array
    {
        return [
            'label'      => ['nullable','string','max:50'],
            'city'       => ['sometimes','required','string','max:100'],
            'street'     => ['sometimes','required','string','max:255'],
            'is_default' => ['boolean'],
        ];
    }
}
