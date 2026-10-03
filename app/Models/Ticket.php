<?php

namespace App\Models;

use App\Enums\TicketSource;
use App\Enums\TicketStatus;
use App\Traits\HasUid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Ticket extends Model
{
    use HasFactory, HasUid;

    protected $fillable = [
        'queue_id',
        'number',
        'tracking_code',
        'source',
        'status',
        'joined_at',
        'called_at',
        'serving_at',
        'served_at',
        'checked_in_at',
        'checked_in_by',
        'presence_confirmed_at',
        'created_by',
        'called_by',
    ];

    protected $casts = [
        'source' => TicketSource::class,
        'status' => TicketStatus::class,
        'joined_at' => 'datetime',
        'called_at' => 'datetime',
        'serving_at' => 'datetime',
        'served_at' => 'datetime',
        'checked_in_at' => 'datetime',
        'presence_confirmed_at' => 'datetime',
    ];

    public function queue(): BelongsTo
    {
        return $this->belongsTo(Queue::class);
    }

    public function checkedInBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_in_by');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function calledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'called_by');
    }

    public function notificationPreference(): HasOne
    {
        return $this->hasOne(NotificationPreference::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(TicketHistory::class);
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', [
            TicketStatus::WAITING->value,
            TicketStatus::CALLED->value,
            TicketStatus::SERVING->value,
        ]);
    }

    public function scopeWaiting($query)
    {
        return $query->where('status', TicketStatus::WAITING->value);
    }

    public function scopeForQueue($query, $queueId)
    {
        return $query->where('queue_id', $queueId);
    }

    public function scopeWhereTrackingCode($query, string $code)
    {
        return $query->where('tracking_code', $code);
    }

    public function isFinal(): bool
    {
        return $this->status->isFinal();
    }
}
