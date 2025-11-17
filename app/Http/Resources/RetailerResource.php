<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RetailerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'company_name' => $this->company_name,
            'business_type' => $this->business_type,
            'size_category' => $this->size_category,
            'primary_location' => $this->primary_location,
            'subscription_tier' => $this->subscription_tier,
            'api_key' => $this->api_key,
            'is_active' => $this->is_active,
        ];
    }
}
