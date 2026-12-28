<?php

namespace App\Http\Requests\Api\Admin;

use App\Http\Requests\ApiMasterRequest;


class LoginRequest extends ApiMasterRequest
{

    public function rules(): array
    {
        //return [
                    //$isEmail = str_contains((string) $this->input('login'), '@');
        return [
            'login' => ['required', 'email'],
            'password' => ['required','string'],
        
        ];
    }
}
