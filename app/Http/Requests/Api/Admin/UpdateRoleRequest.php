<?php

namespace App\Http\Requests\Api\Admin;

use App\Http\Requests\ApiMasterRequest;
use Illuminate\Validation\Rule;

class UpdateRoleRequest extends ApiMasterRequest
{

    public function rules(): array
    {
        return [
            'name' => ['required','string','max:50',Rule::unique('roles','name')
            ->ignore($this->role->id)],
            'permissions'=>['required','array'],
            'permisiions.*' =>['required','exists:permissions,id']
        ];
    }
}
