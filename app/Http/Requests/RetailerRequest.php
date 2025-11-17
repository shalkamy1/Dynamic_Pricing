<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RetailerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_name' => 'string|max:255',
            'business_type' => 'string|max:100',
            'size_category' => 'string|max:50',
            'primary_location' => 'string',
            'subscription_tier' => 'string|max:50',
            'api_key' => 'string|max:255|unique:retailers,api_key',
            'is_active' => 'integer',
        ];
    }
}
