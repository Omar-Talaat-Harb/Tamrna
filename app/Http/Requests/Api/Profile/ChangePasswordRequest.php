<?php

namespace App\Http\Requests\Api\Profile;
use App\Http\Requests\ApiMasterRequest;


class ChangePasswordRequest extends ApiMasterRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'password'=>['required','string','min:6','confirmed'],
            'current_password' => ['required','string']
        ];
    }
}
