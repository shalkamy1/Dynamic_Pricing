<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'retailer_id' => $this->retailer_id,
            'sku' => $this->sku,
            'product_name' => $this->product_name,
            'category_id' => $this->category_id,
            'brand' => $this->brand,
            'description' => $this->description,
            'cost_price' => $this->cost_price,
            'min_margin_percent' => $this->min_margin_percent,
            'target_margin_percent' => $this->target_margin_percent,
            'weight_kg' => $this->weight_kg,
            'dimensions_cm' => $this->dimensions_cm,
            'barcode' => $this->barcode,
            'supplier_info' => $this->supplier_info,
            'is_active' => $this->is_active,
        ];
    }
}
