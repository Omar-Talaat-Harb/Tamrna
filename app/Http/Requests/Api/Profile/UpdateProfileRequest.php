<?php

namespace App\Http\Requests\Api\profile;

use App\Http\Requests\ApiMasterRequest;

class UpdateProfileRequest extends ApiMasterRequest
{

    public function rules(): array
    {
        return [
            'firstname'=>['sometimes','string'],
            'lastname'=>['sometimes','string'],
            'email' => ['sometimes','unique:users,email'],
            'phone_number' => ['sometimes','unique:users,phone_number,except,id']
        ];
    }
}
