<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailCrmParty extends Model
{
    protected $table = 'b0023_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'preferred_aisle', 'last_visit_on', 'account_note'];

    protected $casts = ['last_visit_on' => 'date'];
}
