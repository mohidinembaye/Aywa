<?php

namespace App\Http\Controllers\Web;

use App\Facades\AywaQueue;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * Contrôleur Web pour l'écran d'affichage public TV / Kiosk d'une file d'attente.
 * Réutilise exclusivement la façade AywaQueue et les données du snapshot.
 */
class QueueDisplayController extends Controller
{
    /**
     * Affiche l'écran TV/Kiosk public d'une file d'attente.
     */
    public function show(string $queue): View
    {
        $queueModel = AywaQueue::findQueue($queue);

        if (! $queueModel) {
            abort(404, 'File d\'attente introuvable.');
        }

        $snapshot = AywaQueue::getSnapshot($queueModel->id);

        return view('queues.display', [
            'queue' => $queueModel,
            'snapshot' => $snapshot,
        ]);
    }
}
