<?php

namespace App\Models;

use App\Enums\NotificationChannel;
use App\Traits\HasUid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationPreference extends Model
{
    use HasFactory, HasUid;

    protected $fillable = [
        'ticket_id',
        'channel',
        'destination',
        'notified_approaching',
        'notified_preparing',
        'notified_imminent',
        'notified_called',
    ];

    protected $casts = [
        'channel' => NotificationChannel::class,
        'notified_approaching' => 'boolean',
        'notified_preparing' => 'boolean',
        'notified_imminent' => 'boolean',
        'notified_called' => 'boolean',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }
}
