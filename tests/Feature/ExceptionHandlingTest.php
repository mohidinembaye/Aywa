<?php

namespace Tests\Feature;

use App\Exceptions\InvalidTicketTransitionException;
use App\Exceptions\QueueClosedException;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ExceptionHandlingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Routes d'essais simulant le déclenchement d'exceptions métier depuis un Service/Contrôleur
        Route::get('/test/exceptions/transition-api', function () {
            throw new InvalidTicketTransitionException('Transition de statut impossible : le ticket a déjà été servi.');
        });

        Route::get('/test/exceptions/transition-web', function () {
            throw new InvalidTicketTransitionException('Transition de statut impossible : le ticket a déjà été servi.');
        });

        Route::get('/test/exceptions/queue-closed-api', function () {
            throw new QueueClosedException('La file d\'attente du guichet est fermée pour la journée.');
        });

        Route::get('/test/exceptions/queue-closed-web', function () {
            throw new QueueClosedException('La file d\'attente du guichet est fermée pour la journée.');
        });
    }

    /**
     * 1. Vérifie que InvalidTicketTransition retourne le code HTTP 409 et un JSON propre côté API.
     */
    public function test_invalid_ticket_transition_returns_clean_json_and_409_on_api(): void
    {
        $response = $this->getJson('/test/exceptions/transition-api');

        $response->assertStatus(409);
        $response->assertJson([
            'message' => 'Transition de statut impossible : le ticket a déjà été servi.',
            'code' => 'INVALID_TICKET_TRANSITION',
            'status' => 409,
        ]);

        $this->assertNoTechnicalInformationLeaked($response->getContent());
    }

    /**
     * 2. Vérifie que InvalidTicketTransition retourne une réponse Web propre avec code HTTP 409.
     */
    public function test_invalid_ticket_transition_returns_clean_web_view_and_409(): void
    {
        $response = $this->get('/test/exceptions/transition-web');

        $response->assertStatus(409);
        $response->assertSee('Transition de statut impossible : le ticket a déjà été servi.');
        $response->assertSee('Transition de ticket non autorisée');

        $this->assertNoTechnicalInformationLeaked($response->getContent());
    }

    /**
     * 3. Vérifie que QueueClosed retourne le code HTTP 409 et un JSON propre côté API.
     */
    public function test_queue_closed_returns_clean_json_and_409_on_api(): void
    {
        $response = $this->getJson('/test/exceptions/queue-closed-api');

        $response->assertStatus(409);
        $response->assertJson([
            'message' => 'La file d\'attente du guichet est fermée pour la journée.',
            'code' => 'QUEUE_CLOSED',
            'status' => 409,
        ]);

        $this->assertNoTechnicalInformationLeaked($response->getContent());
    }

    /**
     * 4. Vérifie que QueueClosed retourne une réponse Web propre avec code HTTP 409.
     */
    public function test_queue_closed_returns_clean_web_view_and_409(): void
    {
        $response = $this->get('/test/exceptions/queue-closed-web');

        $response->assertStatus(409);
        $response->assertSee('La file d\'attente du guichet est fermée pour la journée.');
        $response->assertSee('File d\'attente fermée');

        $this->assertNoTechnicalInformationLeaked($response->getContent());
    }

    /**
     * 5. Vérifie que les réponses d'erreurs ne divulguent aucune information technique interne.
     */
    public function test_responses_never_leak_stack_traces_or_internal_paths(): void
    {
        $apiResponse = $this->getJson('/test/exceptions/transition-api');
        $webResponse = $this->get('/test/exceptions/transition-web');

        foreach ([$apiResponse->getContent(), $webResponse->getContent()] as $content) {
            $this->assertNoTechnicalInformationLeaked($content);
        }
    }

    /**
     * Assertion personnalisée vérifiant l'absence absolue de fuites techniques (CdC I11).
     */
    protected function assertNoTechnicalInformationLeaked(string $content): void
    {
        // Aucun stack trace
        $this->assertStringNotContainsString('Stack trace:', $content);
        $this->assertStringNotContainsString('#0 /', $content);
        $this->assertStringNotContainsString('trace', strtolower($content));

        // Aucun chemin de fichier serveur
        $this->assertStringNotContainsString('/home/aissatou-barry', $content);
        $this->assertStringNotContainsString('/vendor/', $content);
        $this->assertStringNotContainsString('.php', $content);

        // Aucune classe d'exception interne PHP
        $this->assertStringNotContainsString('InvalidTicketTransitionException', $content);
        $this->assertStringNotContainsString('QueueClosedException', $content);
        $this->assertStringNotContainsString('DomainException', $content);

        // Aucune requête SQL
        $this->assertStringNotContainsString('SELECT * FROM', $content);
        $this->assertStringNotContainsString('SQLSTATE', $content);
    }
}
