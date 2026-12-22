<?php

namespace App\Http\Requests\Api\Auth;

use App\Http\Requests\ApiMasterRequest;


class ResetPasswordRequest extends ApiMasterRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' =>['required','email:filter'],
            'password' => ['required','string','min:6','confirmed']
        ];
    }
}
