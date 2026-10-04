<?php

use App\Http\Controllers\QueueController;
use App\Models\Queue;
use App\Policies\QueuePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

Gate::policy(Queue::class, QueuePolicy::class);

Route::middleware(['web'])->group(function () {
    Route::get('/agent/queues/{queue}', [QueueController::class, 'agent'])
        ->name('queue.agent');

    Route::get('/host/queues/{queue}', [QueueController::class, 'host'])
        ->name('queue.host');

    Route::post('/agent/queues/{queue}/call-next', [QueueController::class, 'callNext'])
        ->name('queue.call-next');
});
