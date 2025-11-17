<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'retailer_id' => 'string|max:36',
            'sku' => 'string|max:100',
            'product_name' => 'string|max:500',
            'category_id' => 'string|max:36',
            'brand' => 'string|max:255',
            'description' => 'string',
            'cost_price' => 'numeric',
            'min_margin_percent' => 'numeric',
            'target_margin_percent' => 'numeric',
            'weight_kg' => 'numeric',
            'dimensions_cm' => 'string|max:50',
            'barcode' => 'string|max:50',
            'supplier_info' => 'string',
            'is_active' => 'integer',
        ];
    }
}
