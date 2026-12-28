<?php

namespace App\Http\Requests\Api\Admin;

use App\Http\Requests\ApiMasterRequest;

class RegisterRequest extends ApiMasterRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required','string','min:3'],
            'email' => ['required','email:filter','unique:users,email'],
            'password' => ['required','string','min:6','confirmed'],
            'phone_number' => ['nullable','string','regex:/^01[0125][0-9]{8}$/','unique:users,phone_number'],
            'role' => ['in:admin,user'],
        ];
    }
}
