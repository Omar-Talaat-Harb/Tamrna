<?php

namespace App\Http\Requests\Api\Auth;

use App\Http\Requests\ApiMasterRequest;

class LoginRequest extends ApiMasterRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isEmail = str_contains((string) $this->input('login'), '@');
        return [
            'login' => $isEmail
                ? ['required', 'email']
                : ['required', 'regex:/^01[0125][0-9]{8}$/'],
            //'login' => ['required','string'],
            'password' => ['required','string'],
        ];
    }
}
