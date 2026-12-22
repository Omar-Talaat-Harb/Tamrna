<?php
namespace App\Http\Requests\Api\Admin;

use App\Http\Requests\ApiMasterRequest;



class CreateRoleRequest extends ApiMasterRequest
{

    public function rules(): array
    {
        return [
            'name' => ['required','string','max:50','unique:roles,name']
        ];
    }
}
