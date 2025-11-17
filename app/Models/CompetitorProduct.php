<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompetitorProduct extends Model
{
    /** @use HasFactory<\Database\Factories\CompetitorProductFactory> */
    use HasFactory;
    protected $table ='competitor_products';

protected $fillable=['product_name','product_url','competitor_id'];
}
