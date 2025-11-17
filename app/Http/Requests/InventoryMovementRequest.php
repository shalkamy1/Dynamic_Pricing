<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InventoryMovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => 'string|max:36',
            'movement_type' => 'string|max:50',
            'quantity' => 'integer',
            'unit_cost' => 'numeric',
            'reference_id' => 'string|max:36',
            'notes' => 'string',
        ];
    }
}
