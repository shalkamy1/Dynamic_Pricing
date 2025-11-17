<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PricingStrategy extends Model
{
    /** @use HasFactory<\Database\Factories\PricingStrategyFactory> */
    use HasFactory;
    protected $table = 'pricing_strategies';

    protected $fillable = [
        'retailer_id',
        'strategy_name',
        'strategy_type',
        'cost_plus',
        'competitive',
        'dynamic',
        'promotional',
        'description',
        'rules_config',
        'priority',
        'is_active',
        'created_at',
        'updated_at',
        'strategy_type',      // 'discount', 'markup', 'dynamic', 'competitive'
        'discount_percent',   // للخصم
        'markup_percent',     // للزيادة
        'adjustment_percent', // للتعديل الديناميكي
        'description',
        'is_active'

    ];
    public function productPricings()
    {
        return $this->hasMany(ProductPrice::class);
    }
}
