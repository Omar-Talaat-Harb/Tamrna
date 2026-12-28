<?php

namespace App\Http\Requests\Api\Admin;

use App\Http\Requests\ApiMasterRequest;


class CreateBannerRequest extends ApiMasterRequest
{

    public function rules(): array
    {
        return [
            'user_id' => ['required','numeric','exists:users,id'],
            'title' => ['required','string'],
            'image' => ['required','string'],
            'position' =>['required','string'],
            'is_active' =>['required','boolean'],
        ];
    }
}
