<?php

namespace App\Models;

use App\Traits\HasUid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QueueSetting extends Model
{
    use HasFactory, HasUid;

    protected $fillable = [
        'queue_id',
        'presence_grace_period_seconds',
        'alert_threshold_approaching',
        'alert_threshold_preparing',
        'alert_threshold_imminent',
    ];

    protected $casts = [
        'presence_grace_period_seconds' => 'integer',
        'alert_threshold_approaching' => 'integer',
        'alert_threshold_preparing' => 'integer',
        'alert_threshold_imminent' => 'integer',
    ];

    public function queue(): BelongsTo
    {
        return $this->belongsTo(Queue::class);
    }
}
