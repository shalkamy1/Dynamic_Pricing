<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PricingStrategyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'retailer_id' => $this->retailer_id,
            'strategy_name' => $this->strategy_name,
            'strategy_type' => $this->strategy_type,
            'description' => $this->description,
            'rules_config' => $this->rules_config,
            'priority' => $this->priority,
            'is_active' => $this->is_active,
        ];
    }
}
