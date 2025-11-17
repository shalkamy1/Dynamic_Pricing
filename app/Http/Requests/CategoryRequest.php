<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_name' => 'string|max:255',
            'parent_category_id' => 'string|max:36',
            'description' => 'string',
            'seasonal_factor' => 'numeric',
        ];
    }
}
