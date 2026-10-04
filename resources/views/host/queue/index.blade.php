<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>État de la file</title>
</head>
<body>
    <h1>État de la file</h1>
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

    <p>Lecture seule : aucune action n'est disponible pour l'hôte.</p>
</body>
</html>
