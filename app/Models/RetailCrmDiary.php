<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailCrmDiary extends Model
{
    protected $table = 'b0023_diary';

    protected $fillable = ['entry_title', 'happened_at', 'owner_name', 'location_name', 'severity', 'attachment_ref'];

    protected $casts = ['happened_at' => 'datetime'];
}
