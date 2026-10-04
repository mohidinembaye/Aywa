<?php

namespace App\Providers\Modules;

use App\Exceptions\InvalidTicketTransitionException;
use App\Exceptions\QueueClosedException;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\ServiceProvider;

class ExceptionServiceProvider extends ServiceProvider
{
    /**
     * Enregistre les services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Amorce la gestion et la traduction centralisées des exceptions métier.
     */
    public function boot(): void
    {
        if (! $this->app->bound(ExceptionHandler::class)) {
            return;
        }

        /** @var ExceptionHandler $handler */
        $handler = $this->app->make(ExceptionHandler::class);

        // 1. Évite d'encombrer les logs système avec les exceptions métier prévisibles
        if (method_exists($handler, 'ignore')) {
            $handler->ignore(InvalidTicketTransitionException::class);
            $handler->ignore(QueueClosedException::class);
        }

        // 2. Traduction centralisée de InvalidTicketTransitionException
        if (method_exists($handler, 'renderable')) {
            $handler->renderable(function (InvalidTicketTransitionException $e, Request $request): JsonResponse|Response {
                return $this->renderBusinessException(
                    request: $request,
                    message: $e->getMessage(),
                    errorCode: 'INVALID_TICKET_TRANSITION',
                    title: 'Transition de ticket non autorisée',
                    statusCode: 409
                );
            });

            // 3. Traduction centralisée de QueueClosedException
            $handler->renderable(function (QueueClosedException $e, Request $request): JsonResponse|Response {
                return $this->renderBusinessException(
                    request: $request,
                    message: $e->getMessage(),
                    errorCode: 'QUEUE_CLOSED',
                    title: 'File d\'attente fermée',
                    statusCode: 409
                );
            });
        }
    }

    /**
     * Construit une réponse propre sans stack trace ni divulgation technique interne.
     */
    protected function renderBusinessException(
        Request $request,
        string $message,
        string $errorCode,
        string $title,
        int $statusCode
    ): JsonResponse|Response {
        // Contexte API / JSON
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => $message,
                'code' => $errorCode,
                'status' => $statusCode,
            ], $statusCode);
        }

        // Contexte Web classique
        return response()->view('errors.business', [
            'title' => $title,
            'message' => $message,
            'code' => $statusCode,
        ], $statusCode);
    }
}
