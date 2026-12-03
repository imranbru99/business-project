<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessProjectSupply extends Model
{
    protected $table = 'b0936_supply';

    protected $fillable = ['supplier_name', 'item_name', 'pack_qty', 'next_delivery', 'min_order', 'warehouse_name'];

    protected $casts = ['next_delivery' => 'date'];
}
