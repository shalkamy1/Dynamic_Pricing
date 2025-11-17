<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompetitorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'retailer_id' => 'string|max:36',
            'competitor_name' => 'string|max:255',
            'website_url' => 'string',
            'business_type' => 'string|max:100',
            'market_position' => 'string|max:50',
            'monitoring_priority' => 'integer',
            'scraping_frequency_hours' => 'integer',
            'last_scraped_at' => 'date',
            'is_active' => 'integer',
        ];
    }
}
