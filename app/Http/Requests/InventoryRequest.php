<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InventoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => 'string|max:36',
            'current_stock' => 'integer',
            'reserved_stock' => 'integer',
            'available_stock' => 'integer',
            'reorder_point' => 'integer',
            'max_stock_level' => 'integer',
            'warehouse_location' => 'string|max:100',
            'last_updated' => 'date',
        ];
    }
}
