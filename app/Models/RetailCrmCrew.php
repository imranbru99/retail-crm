<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailCrmCrew extends Model
{
    protected $table = 'b0023_crew';

    protected $fillable = ['crew_name', 'role_title', 'hired_on', 'skill_name', 'badge_code', 'language_name'];

    protected $casts = ['hired_on' => 'date'];
}
