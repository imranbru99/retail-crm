<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailCrmSupply extends Model
{
    protected $table = 'b0023_supply';

    protected $fillable = ['supplier_name', 'item_name', 'preferred', 'min_order', 'contract_until', 'supply_note'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
