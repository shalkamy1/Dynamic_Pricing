<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;
    protected $table ='products';
protected $fillable = [
    'id',
    'retailer_id',
    'sku',
    'product_name',
    'category_id',
    'brand',
    'description',
    'cost_price',

    'min_margin_percent',
    'target_margin_percent',
    'weight_kg',
    'dimensions_cm',
    'barcode',
    'supplier_info',
    'is_active'
];
    protected $casts = [
        'supplier_info' => 'array',
    ];


public function pricingRecommendations(){
    return $this->hasMany(PricingRecommendation::class);
}
public function  productprice(){
    return $this->hasOne(ProductPrice::class);
}
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
    public function inventory(){
    return $this->hasOne(Inventory::class);
    }
public function ProductStatistecs()
{
    return $this->hasOne(ProductStatistecs::class);
}
}
