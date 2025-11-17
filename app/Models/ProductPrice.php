<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductPrice extends Model
{
    /** @use HasFactory<\Database\Factories\ProductPriceFactory> */
    use HasFactory;

    protected $table = 'product_prices';

    protected $fillable = [
        'id',
        'product_id',
        'price',
        'original_price',
        'currency',
        'price_type',
        'strategy_id',
        'margin_percent',
        'calculated_margin',
        'effective_from',
        'effective_to',
        'reason_for_change',
        'auto_generated'
    ];

    /**
     * Get the product that owns the price.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Scope a query to order prices by price_type in descending order.
     */
    public function scopeOrderByPriceTypeDesc($query)
    {
        return $query->orderBy('price_type', 'desc');
    }

    /**
     * Accessor for calculated margin
     */
    public function getCalculatedMarginAttribute()
    {
        if ($this->original_price && $this->price) {
            return round((($this->original_price - $this->price) / $this->original_price) * 100, 2);
        }
        return null;
    }
    public function strategy()
    {
        return $this->belongsTo(PricingStrategy::class, 'strategy_id');
    }

}
