<?php

namespace Database\Seeders;

use App\Enums\NotificationChannel;
use App\Enums\TicketSource;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Models\Establishment;
use App\Models\NotificationPreference;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\QueuePlan;
use App\Models\QueueSetting;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\TicketHistory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class AywaDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! Schema::hasTable('organizations')) {
            return;
        }

        $today = Carbon::today('UTC')->toDateString();

        // 1. ORGANISATION 1 : BANQUE HORIZON
        $banque = Organization::updateOrCreate(
            ['slug' => 'banque-horizon'],
            [
                'name' => 'Banque Horizon',
                'category' => 'banque',
                'category_label' => 'Banque & Finance',
                'address' => 'Avenue Léopold Sédar Senghor, Dakar Plateau',
                'city' => 'Dakar',
                'phone' => '+221 33 849 00 00',
                'email' => 'contact@banquehorizon.sn',
                'description' => 'Établissement bancaire de premier ordre au Sénégal. Services aux particuliers, entreprises et gestion de patrimoine.',
                'opening_hours' => '08:00 - 16:30',
                'is_active' => true,
                'active_tickets_count' => 12,
                'estimated_wait_time' => 15,
            ]
        );

        $banquePlateau = Establishment::updateOrCreate(
            ['slug' => 'dakar-plateau', 'organization_id' => $banque->id],
            [
                'name' => 'Banque Horizon — Agence Dakar Plateau',
                'city' => 'Dakar',
                'address' => 'Place de l\'Indépendance x Av. Senghor',
                'phone' => '+221 33 849 00 01',
                'email' => 'plateau@banquehorizon.sn',
                'is_active' => true,
            ]
        );

        // Services de Banque Horizon (Caisse, Ouverture de compte, Conseiller clientèle)
        $serviceCaisse = Service::updateOrCreate(
            ['slug' => 'caisse', 'establishment_id' => $banquePlateau->id],
            [
                'name' => 'Caisse',
                'prefix' => 'C',
                'description' => 'Versements, retraits d\'espèces, remises de chèques et opérations de caisse courantes.',
                'default_duration_minutes' => 10,
                'is_active' => true,
            ]
        );

        $serviceOuverture = Service::updateOrCreate(
            ['slug' => 'ouverture-compte', 'establishment_id' => $banquePlateau->id],
            [
                'name' => 'Ouverture de compte',
                'prefix' => 'O',
                'description' => 'Création de comptes courants, d\'épargne et souscription aux cartes bancaires.',
                'default_duration_minutes' => 25,
                'is_active' => true,
            ]
        );

        $serviceConseiller = Service::updateOrCreate(
            ['slug' => 'conseiller-clientele', 'establishment_id' => $banquePlateau->id],
            [
                'name' => 'Conseiller clientèle',
                'prefix' => 'K',
                'description' => 'Crédits, placements, assurances et entretiens personnalisés.',
                'default_duration_minutes' => 20,
                'is_active' => true,
            ]
        );

        // Plans de files Banque Horizon (Lundi à Vendredi)
        foreach ([$serviceCaisse, $serviceOuverture, $serviceConseiller] as $srv) {
            for ($day = 1; $day <= 5; $day++) {
                QueuePlan::updateOrCreate(
                    ['service_id' => $srv->id, 'day_of_week' => $day],
                    [
                        'opens_at' => '08:00:00',
                        'closes_at' => '16:30:00',
                        'is_active' => true,
                    ]
                );
            }
        }

        // File unique du jour pour la Caisse
        $queueCaisse = Queue::updateOrCreate(
            ['service_id' => $serviceCaisse->id, 'date' => $today],
            [
                'status' => 'open',
                'opened_at' => Carbon::now('UTC')->subHours(2),
            ]
        );

        QueueSetting::updateOrCreate(
            ['queue_id' => $queueCaisse->id],
            [
                'presence_grace_period_seconds' => 300, // 5 minutes
                'alert_threshold_approaching' => 20,
                'alert_threshold_preparing' => 5,
                'alert_threshold_imminent' => 1,
            ]
        );

        // 2. ORGANISATION 2 : CLINIQUE DE L'ESPOIR
        $clinique = Organization::updateOrCreate(
            ['slug' => 'clinique-de-lespoir'],
            [
                'name' => 'Clinique de l\'Espoir',
                'category' => 'sante',
                'category_label' => 'Santé & Soins',
                'address' => 'Route de la Corniche Ouest, Fann Résidence',
                'city' => 'Dakar',
                'phone' => '+221 33 869 10 10',
                'email' => 'contact@clinique-espoir.sn',
                'description' => 'Soins médicaux pluridisciplinaires, médecine générale et consultations d\'urgence.',
                'opening_hours' => '07:30 - 18:00',
                'is_active' => true,
                'active_tickets_count' => 8,
                'estimated_wait_time' => 20,
            ]
        );

        $cliniqueFann = Establishment::updateOrCreate(
            ['slug' => 'clinique-fann', 'organization_id' => $clinique->id],
            [
                'name' => 'Clinique de l\'Espoir — Fann',
                'city' => 'Dakar',
                'address' => 'Rue Aimé Césaire, Fann',
                'phone' => '+221 33 869 10 11',
                'email' => 'fann@clinique-espoir.sn',
                'is_active' => true,
            ]
        );

        $serviceConsultation = Service::updateOrCreate(
            ['slug' => 'consultation-generale', 'establishment_id' => $cliniqueFann->id],
            [
                'name' => 'Consultation générale',
                'prefix' => 'M',
                'description' => 'Consultations de médecine générale et orientations spécialisées.',
                'default_duration_minutes' => 20,
                'is_active' => true,
            ]
        );

        for ($day = 1; $day <= 6; $day++) {
            QueuePlan::updateOrCreate(
                ['service_id' => $serviceConsultation->id, 'day_of_week' => $day],
                [
                    'opens_at' => '07:30:00',
                    'closes_at' => '15:00:00',
                    'is_active' => true,
                ]
            );
        }

        $queueConsultation = Queue::updateOrCreate(
            ['service_id' => $serviceConsultation->id, 'date' => $today],
            [
                'status' => 'open',
                'opened_at' => Carbon::now('UTC')->subHours(1),
            ]
        );

        QueueSetting::updateOrCreate(
            ['queue_id' => $queueConsultation->id],
            [
                'presence_grace_period_seconds' => 300,
                'alert_threshold_approaching' => 15,
                'alert_threshold_preparing' => 5,
                'alert_threshold_imminent' => 1,
            ]
        );

        // 3. COMPTES UTILISATEURS DE DÉMONSTRATION (conforme au cahier des charges)
        $defaultPassword = Hash::make('password');
        $demoAdminPassword = config('app.demo_admin_password');

        if (app()->isProduction() && (! is_string($demoAdminPassword) || $demoAdminPassword === '')) {
            throw new RuntimeException('DEMO_ADMIN_PASSWORD doit être défini pour créer le compte administrateur de démonstration en production.');
        }

        // Admin Plateforme
        User::updateOrCreate(
            ['email' => 'admin@aywa.sn'],
            [
                'name' => 'Administrateur AYWA',
                'password' => Hash::make($demoAdminPassword ?: 'password'),
                'role' => UserRole::ADMIN,
                'organization_id' => null,
                'establishment_id' => null,
                'is_active' => true,
            ]
        );

        // Agent Banque Horizon
        $agentBanque = User::updateOrCreate(
            ['email' => 'agent.banque@horizon.sn'],
            [
                'name' => 'Amadou Diallo',
                'password' => $defaultPassword,
                'role' => UserRole::AGENT,
                'organization_id' => $banque->id,
                'establishment_id' => $banquePlateau->id,
                'is_active' => true,
            ]
        );

        // Hôte Banque Horizon
        $hoteBanque = User::updateOrCreate(
            ['email' => 'hote.plateau@horizon.sn'],
            [
                'name' => 'Mariama Ba',
                'password' => $defaultPassword,
                'role' => UserRole::HOST,
                'organization_id' => $banque->id,
                'establishment_id' => $banquePlateau->id,
                'is_active' => true,
            ]
        );

        // Agent Clinique
        User::updateOrCreate(
            ['email' => 'agent.clinique@clinique.sn'],
            [
                'name' => 'Dr. Moussa Ndiaye',
                'password' => $defaultPassword,
                'role' => UserRole::AGENT,
                'organization_id' => $clinique->id,
                'establishment_id' => $cliniqueFann->id,
                'is_active' => true,
            ]
        );

        // Hôte Clinique
        User::updateOrCreate(
            ['email' => 'hote.clinique@clinique.sn'],
            [
                'name' => 'Awa Diop',
                'password' => $defaultPassword,
                'role' => UserRole::HOST,
                'organization_id' => $clinique->id,
                'establishment_id' => $cliniqueFann->id,
                'is_active' => true,
            ]
        );

        // 4. TICKETS DE DÉMONSTRATION DANS LA FILE CAISSE (A42 online, A43 onsite, A44 online)
        $t42 = Ticket::updateOrCreate(
            ['queue_id' => $queueCaisse->id, 'number' => 'C42'],
            [
                'tracking_code' => 'AYWA-C42-X7P',
                'source' => TicketSource::ONLINE,
                'status' => TicketStatus::WAITING,
                'joined_at' => Carbon::now('UTC')->subMinutes(30),
            ]
        );
        NotificationPreference::updateOrCreate(
            ['ticket_id' => $t42->id],
            [
                'channel' => NotificationChannel::EMAIL,
                'destination' => 'usager42@example.sn',
            ]
        );
        TicketHistory::create([
            'ticket_id' => $t42->id,
            'from_status' => null,
            'to_status' => TicketStatus::WAITING->value,
            'reason' => 'Création en ligne',
            'created_at' => Carbon::now('UTC')->subMinutes(30),
        ]);

        $t43 = Ticket::updateOrCreate(
            ['queue_id' => $queueCaisse->id, 'number' => 'C43'],
            [
                'tracking_code' => 'AYWA-C43-K9L',
                'source' => TicketSource::ONSITE,
                'status' => TicketStatus::WAITING,
                'joined_at' => Carbon::now('UTC')->subMinutes(20),
                'created_by' => $hoteBanque->id,
            ]
        );
        NotificationPreference::updateOrCreate(
            ['ticket_id' => $t43->id],
            [
                'channel' => NotificationChannel::EMAIL,
                'destination' => 'bob.ndiaye@aywa.test',
            ]
        );
        TicketHistory::create([
            'ticket_id' => $t43->id,
            'from_status' => null,
            'to_status' => TicketStatus::WAITING->value,
            'reason' => 'Prise sur place par l\'hôte Mariama Ba',
            'created_at' => Carbon::now('UTC')->subMinutes(20),
        ]);

        $t44 = Ticket::updateOrCreate(
            ['queue_id' => $queueCaisse->id, 'number' => 'C44'],
            [
                'tracking_code' => 'AYWA-C44-M3Q',
                'source' => TicketSource::ONLINE,
                'status' => TicketStatus::WAITING,
                'joined_at' => Carbon::now('UTC')->subMinutes(10),
            ]
        );
        NotificationPreference::updateOrCreate(
            ['ticket_id' => $t44->id],
            [
                'channel' => NotificationChannel::NONE,
            ]
        );
        TicketHistory::create([
            'ticket_id' => $t44->id,
            'from_status' => null,
            'to_status' => TicketStatus::WAITING->value,
            'reason' => 'Création en ligne',
            'created_at' => Carbon::now('UTC')->subMinutes(10),
        ]);
    }
}
