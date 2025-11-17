<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PricingStrategyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'retailer_id' => 'string|max:36',
            'strategy_name' => 'string|max:255',
            'strategy_type' => 'string|max:100',
            'description' => 'string',
            'rules_config' => 'string',
            'priority' => 'integer',
            'is_active' => 'integer',
        ];
    }
}
