<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailCrmCash extends Model
{
    protected $table = 'b0023_cash';

    protected $fillable = ['money_title', 'payer_name', 'net_amount', 'reference_code', 'chase_on', 'receipt_sent'];

    protected $casts = ['net_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean'];
}
