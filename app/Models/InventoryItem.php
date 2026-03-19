<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    protected $fillable = [
        'name',
        'type', // medicine, consumable
        'sku',
        'unit', // mg, ml, box, pieces
        'quantity',
        'minimum_stock_level',
        'price',
        'description',
    ];
}
