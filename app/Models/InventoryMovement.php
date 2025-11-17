<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryMovement extends Model
{
    /** @use HasFactory<\Database\Factories\InventoryMovementFactory> */
    use HasFactory;
    protected $table ='inventory_movements';
    protected $fillable = [ 'product_id','movement_type','quantity','created_at','updated_at'];

}
