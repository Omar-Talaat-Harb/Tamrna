<?php

namespace App\Http\Requests\Api\Admin;

use App\Http\Requests\ApiMasterRequest;


class updateBannerRequest extends ApiMasterRequest
{

    public function rules(): array
    {
        return [
            'title' => ['sometimes','string'],
            'image' => ['sometimes','string'],
            'position' =>['sometimes','string'],
            'is_active' =>['sometimes','boolean'],
        ];
    }
}
