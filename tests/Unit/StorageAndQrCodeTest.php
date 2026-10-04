<?php

namespace Tests\Unit;

use App\Contracts\Services\QrCodeServiceInterface;
use App\Contracts\Services\StorageServiceInterface;
use App\Enums\TicketSource;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Services\QrCodeService;
use App\Services\StorageService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StorageAndQrCodeTest extends TestCase
{
    /**
     * Vérifie la résolution du conteneur et le disque par défaut 'minio'.
     */
    public function test_storage_service_binding_and_default_disk(): void
    {
        $storageService = app(StorageServiceInterface::class);

        $this->assertInstanceOf(StorageService::class, $storageService);
        $this->assertEquals('minio', $storageService->defaultDisk());
    }

    /**
     * Vérifie les opérations de stockage sans appel direct à Storage::disk().
     */
    public function test_storage_service_operations_with_isolated_disk(): void
    {
        Storage::fake('minio');
        Storage::fake('custom-disk');

        /** @var StorageServiceInterface $storageService */
        $storageService = app(StorageServiceInterface::class);

        // 1. Écriture sur disque par défaut (minio)
        $this->assertTrue($storageService->put('test/hello.txt', 'Bonjour AYWA'));
        $this->assertTrue($storageService->exists('test/hello.txt'));
        $this->assertEquals('Bonjour AYWA', $storageService->get('test/hello.txt'));
        Storage::disk('minio')->assertExists('test/hello.txt');

        // 2. Écriture avec disque explicite prioritaire
        $this->assertTrue($storageService->put('custom/file.txt', 'Contenu Custom', 'custom-disk'));
        $this->assertTrue($storageService->exists('custom/file.txt', 'custom-disk'));
        Storage::disk('custom-disk')->assertExists('custom/file.txt');
        Storage::disk('minio')->assertMissing('custom/file.txt');

        // 3. Suppression
        $this->assertTrue($storageService->delete('test/hello.txt'));
        $this->assertFalse($storageService->exists('test/hello.txt'));
    }

    /**
     * Vérifie la résolution du service QR Code dans le conteneur.
     */
    public function test_qr_code_service_binding(): void
    {
        $qrService = app(QrCodeServiceInterface::class);

        $this->assertInstanceOf(QrCodeService::class, $qrService);
    }

    /**
     * Vérifie que le QR code généré est un SVG valide sans aucune donnée personnelle (PII).
     */
    public function test_qr_code_generation_contains_zero_pii(): void
    {
        $ticket = new Ticket([
            'number' => 'C01',
            'tracking_code' => 'AYWA-C01-XYZ',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC'),
        ]);

        /** @var QrCodeServiceInterface $qrService */
        $qrService = app(QrCodeServiceInterface::class);

        $svg = $qrService->generateForTicket($ticket);

        $this->assertStringStartsWith('<?xml', $svg);
        $this->assertStringContainsString('<svg', $svg);
        $this->assertStringContainsString('</svg>', $svg);

        // Vérification de sécurité : aucune mention de données personnelles dans la chaîne
        $this->assertStringNotContainsString('email', $svg);
        $this->assertStringNotContainsString('phone', $svg);
        $this->assertStringNotContainsString('destination', $svg);
        $this->assertStringNotContainsString('password', $svg);
    }

    /**
     * Vérifie le stockage du QR Code sur le disque MinIO via StorageServiceInterface.
     */
    public function test_store_and_retrieve_ticket_qr_code(): void
    {
        Storage::fake('minio');

        $ticket = new Ticket([
            'number' => 'C01',
            'tracking_code' => 'AYWA-C01-XYZ',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC'),
        ]);

        /** @var QrCodeServiceInterface $qrService */
        $qrService = app(QrCodeServiceInterface::class);

        $path = $qrService->storeTicketQrCode($ticket);

        $this->assertEquals('qrcodes/AYWA-C01-XYZ.svg', $path);
        Storage::disk('minio')->assertExists('qrcodes/AYWA-C01-XYZ.svg');

        // Récupération de l'URL
        $url = $qrService->getTicketQrCodeUrl($ticket);
        $this->assertNotEmpty($url);
    }
}
