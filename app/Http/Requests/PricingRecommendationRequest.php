<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PricingRecommendationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => 'string|max:36',
            'current_price' => 'numeric',
            'recommended_price' => 'numeric',
            'confidence_score' => 'numeric',
            'expected_sales_lift' => 'numeric',
            'expected_margin_impact' => 'numeric',
            'recommendation_reason' => 'string',
            'supporting_data' => 'string',
            'algorithm_version' => 'string|max:50',
            'applied_at' => 'date',
            'retailer_feedback' => 'string|max:20',
            'actual_performance' => 'string',
        ];
    }
}
