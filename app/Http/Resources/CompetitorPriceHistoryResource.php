<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompetitorPriceHistoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'competitor_product_id' => $this->competitor_product_id,
            'price' => $this->price,
            'original_price' => $this->original_price,
            'currency' => $this->currency,
            'availability_status' => $this->availability_status,
            'stock_level' => $this->stock_level,
            'promotion_details' => $this->promotion_details,
            'scraped_at' => $this->scraped_at,
            'source_url' => $this->source_url,
        ];
    }
}
