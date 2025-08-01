<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Notification extends Model
{
    // You can add custom methods or attributes here if needed

    protected $table = 'notifications';

    // Allow mass assignment for relevant fields
    protected $fillable = [
        'type',
        'notifiable_type',
        'notifiable_id',
        'data',
        'read_at',
    ];

    // Cast 'data' as an array, 'read_at' and timestamps as dates
    protected $casts = [
        'data'    => 'array',
        'read_at' => 'datetime',
    ];
}

