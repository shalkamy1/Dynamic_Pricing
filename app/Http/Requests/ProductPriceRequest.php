<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductPriceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => 'string|max:36',
            'price' => 'numeric',
            'original_price' => 'numeric',
            'currency' => 'string|max:3',
            'price_type' => 'string|max:50',
            'strategy_id' => 'string|max:36',
            'margin_percent' => 'numeric',
            'effective_from' => 'date',
            'effective_to' => 'date',
            'reason_for_change' => 'string',
            'auto_generated' => 'integer',
        ];
    }
}
