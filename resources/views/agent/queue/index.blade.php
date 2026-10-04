<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>File en direct</title>
</head>
<body>
    <h1>File en direct</h1>
    <p>Service : {{ $queue->service?->name ?? 'Service' }}</p>
    <p>Tickets en attente : {{ $snapshot->waitingCount }}</p>
    <p>Ticket appelé : {{ $snapshot->currentlyCalledNumber ?? 'Aucun' }}</p>
    <p>Ticket en cours : {{ $snapshot->currentlyServingNumber ?? 'Aucun' }}</p>

    <ul>
        @forelse ($nextTickets as $ticketNumber)
            <li>{{ $ticketNumber }}</li>
        @empty
            <li>Aucun ticket dans la file.</li>
        @endforelse
    </ul>

    <form method="POST" action="{{ route('queue.call-next', ['queue' => $queue->id]) }}">
        @csrf
        <button type="submit">Appeler le suivant</button>
    </form>
</body>
</html>
