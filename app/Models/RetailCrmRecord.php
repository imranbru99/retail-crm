<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailCrmRecord extends Model
{
    protected $table = 'b0023_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'shelf_price', 'owner_name', 'source_name'];

    protected $casts = ['shelf_price' => 'decimal:2'];
}
