<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductPriceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'product_id' => $this->product_id,
            'price' => $this->price,
            'original_price' => $this->original_price,
            'currency' => $this->currency,
            'price_type' => $this->price_type,
            'strategy_id' => $this->strategy_id,
            'margin_percent' => $this->margin_percent,
            'effective_from' => $this->effective_from,
            'effective_to' => $this->effective_to,
            'reason_for_change' => $this->reason_for_change,
            'auto_generated' => $this->auto_generated,
        ];
    }
}
