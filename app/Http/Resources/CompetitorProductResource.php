<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompetitorProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'competitor_id' => $this->competitor_id,
            'our_product_id' => $this->our_product_id,
            'competitor_sku' => $this->competitor_sku,
            'competitor_product_name' => $this->competitor_product_name,
            'competitor_url' => $this->competitor_url,
            'match_confidence' => $this->match_confidence,
            'is_active' => $this->is_active,
        ];
    }
}
