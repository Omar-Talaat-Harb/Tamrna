<?php

namespace App\Http\Requests\Api\Admin;

use App\Http\Requests\ApiMasterRequest;
use Illuminate\Validation\Rule;


class UpdateOrderRequest extends ApiMasterRequest
{

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(['pending', 'paid', 'cancelled'])],
        ];
    }
}
