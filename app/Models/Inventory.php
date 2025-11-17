<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    /** @use HasFactory<\Database\Factories\InventoryFactory> */
    use HasFactory;
    protected $table ='inventory';
    protected $fillable = [
        'product_id',
        'current_stock',
        'reserved_stock',
        'pending_orders',

        'reorder_point',
        'max_stock_level',
        'warehouse_location',
        'last_updated'
    ];
    public function product(){
        return $this->belongsTo(Product::class);
    }
}
