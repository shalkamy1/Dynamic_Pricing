<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PricingRecommendation extends Model
{
    /** @use HasFactory<\Database\Factories\PricingRecommendationFactory> */
    use HasFactory;
    protected $table ='pricing_recommendations';
}
