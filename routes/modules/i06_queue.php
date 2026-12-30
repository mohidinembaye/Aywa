<?php

use App\Http\Controllers\QueueController;
use App\Models\Queue;
use App\Policies\QueuePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

Gate::policy(Queue::class, QueuePolicy::class);

Route::middleware(['web', 'auth', 'role:agent', 'same.org'])->group(function () {
    Route::get('/agent/queues/{queue}', [QueueController::class, 'agent'])
        ->name('queue.agent');

    Route::post('/agent/queues/{queue}/call-next', [QueueController::class, 'callNext'])
        ->name('queue.call-next');
});

Route::middleware(['web', 'auth', 'role:host', 'same.org'])->group(function () {
    Route::get('/host/queues/{queue}', [QueueController::class, 'host'])
        ->name('queue.host');
});
