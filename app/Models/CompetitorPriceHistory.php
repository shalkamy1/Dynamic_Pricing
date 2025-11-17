<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompetitorPriceHistory extends Model
{
    /** @use HasFactory<\Database\Factories\CompetitorPriceHistoryFactory> */
    use HasFactory;
    protected $table ='competitor_price_history';
protected $fillable=['competitor_id','competitor_product_id','price','original_price','created_at','updated_at'];
}
