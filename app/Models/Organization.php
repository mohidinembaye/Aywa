<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'category_label',
        'address',
        'city',
        'phone',
        'email',
        'description',
        'opening_hours',
        'is_active',
        'active_tickets_count',
        'estimated_wait_time',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'active_tickets_count' => 'integer',
        'estimated_wait_time' => 'integer',
    ];
}
