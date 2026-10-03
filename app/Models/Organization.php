<?php

namespace App\Models;

use App\Traits\HasUid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Organization extends Model
{
    use HasFactory, HasUid;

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

    public function establishments(): HasMany
    {
        return $this->hasMany(Establishment::class);
    }

    public function services(): HasManyThrough
    {
        return $this->hasManyThrough(Service::class, Establishment::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
