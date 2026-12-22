<?php

namespace App\Http\Requests\Api\Auth;

use App\Http\Requests\ApiMasterRequest;


class RegisterRequest extends ApiMasterRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required','string','min:3'],
            'email' => ['required','email:filter','unique:users,email'],
            'password' => ['required','string','min:6','confirmed'],
            'phone_number' => ['nullable','string','regex:/^01[0125][0-9]{8}$/','unique:users,phone_number'],
            'role_id' => ['numeric'],
        ];
    }
}
