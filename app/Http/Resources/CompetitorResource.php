<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompetitorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'retailer_id' => $this->retailer_id,
            'competitor_name' => $this->competitor_name,
            'website_url' => $this->website_url,
            'business_type' => $this->business_type,
            'market_position' => $this->market_position,
            'monitoring_priority' => $this->monitoring_priority,
            'scraping_frequency_hours' => $this->scraping_frequency_hours,
            'last_scraped_at' => $this->last_scraped_at,
            'is_active' => $this->is_active,
        ];
    }
}
