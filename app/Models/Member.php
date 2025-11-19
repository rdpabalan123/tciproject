<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    // Allow mass assignment on these fields
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'membership_status',
        'subscription_end_date',
        'auto_id',
        'registration_data',
    ];

    // Cast registration_data JSON to array automatically
    protected $casts = [
        'registration_data' => 'array',
        'subscription_end_date' => 'date',
    ];
}
