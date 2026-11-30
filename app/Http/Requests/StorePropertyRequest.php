<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cadastral_reference' => [
                'required',
                'string',
                'size:20',
                'regex:/^[a-zA-Z0-9]{20}$/',
                'unique:properties,cadastral_reference',
            ],
            'address' => [
                'required',
                'string',
                'max:255',
            ],
        ];
    }
}
