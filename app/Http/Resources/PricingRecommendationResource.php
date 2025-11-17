<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PricingRecommendationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'product_id' => $this->product_id,
            'current_price' => $this->current_price,
            'recommended_price' => $this->recommended_price,
            'confidence_score' => $this->confidence_score,
            'expected_sales_lift' => $this->expected_sales_lift,
            'expected_margin_impact' => $this->expected_margin_impact,
            'recommendation_reason' => $this->recommendation_reason,
            'supporting_data' => $this->supporting_data,
            'algorithm_version' => $this->algorithm_version,
            'applied_at' => $this->applied_at,
            'retailer_feedback' => $this->retailer_feedback,
            'actual_performance' => $this->actual_performance,
        ];
    }
}
