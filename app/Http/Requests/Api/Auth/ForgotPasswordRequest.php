<?php

namespace App\Http\Requests\Api\Auth;
use App\Http\Requests\ApiMasterRequest;

class ForgotPasswordRequest extends ApiMasterRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required','email:filter','exists:users,email']
        ];
    }
}
