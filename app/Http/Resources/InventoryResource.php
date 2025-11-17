<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InventoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'product_id' => $this->product_id,
            'current_stock' => $this->current_stock,
            'reserved_stock' => $this->reserved_stock,
            'available_stock' => $this->available_stock,
            'reorder_point' => $this->reorder_point,
            'max_stock_level' => $this->max_stock_level,
            'warehouse_location' => $this->warehouse_location,
            'last_updated' => $this->last_updated,
        ];
    }
}
