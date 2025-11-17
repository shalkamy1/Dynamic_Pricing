<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompetitorPriceHistoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'competitor_product_id' => 'string|max:36',
            'price' => 'numeric',
            'original_price' => 'numeric',
            'currency' => 'string|max:3',
            'availability_status' => 'string|max:50',
            'stock_level' => 'integer',
            'promotion_details' => 'string',
            'scraped_at' => 'date',
            'source_url' => 'string',
        ];
    }
}
