<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompetitorProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'competitor_id' => 'string|max:36',
            'our_product_id' => 'string|max:36',
            'competitor_sku' => 'string|max:100',
            'competitor_product_name' => 'string|max:500',
            'competitor_url' => 'string',
            'match_confidence' => 'numeric',
            'is_active' => 'integer',
        ];
    }
}
