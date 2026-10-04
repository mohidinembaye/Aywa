<?php

namespace App\Exceptions;

use App\Models\Queue;
use DomainException;
use Throwable;

class QueueClosedException extends DomainException
{
    public function __construct(
        string $message = 'La file d\'attente est actuellement fermée ou inactive.',
        public readonly ?Queue $queue = null,
        int $code = 0,
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }
}

// Alias de commodité pour correspondre aux deux conventions mentionnées dans le CdC
class_alias(QueueClosedException::class, 'App\Exceptions\QueueClosed');
