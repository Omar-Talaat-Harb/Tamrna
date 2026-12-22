<?php

namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;

class ApiMasterRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

}
