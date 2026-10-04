<?php

namespace Database\Seeders;

use App\Models\Organization;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (! Schema::hasTable('organizations')) {
            return;
        }

        $organizations = [
            [
                'name' => 'CBAO Agence Kermel',
                'slug' => 'cbao-agence-kermel',
                'category' => 'banque',
                'category_label' => 'Banque & Finance',
                'address' => 'Place Kermel, Dakar Plateau',
                'city' => 'Dakar',
                'phone' => '+221 33 839 90 00',
                'email' => 'contact@cbao.sn',
                'description' => 'Guichets d\'opérations courantes, retraits, dépôts et service client pour particuliers et professionnels.',
                'opening_hours' => '08:00 - 16:30',
                'is_active' => true,
                'active_tickets_count' => 8,
                'estimated_wait_time' => 12,
            ],
            [
                'name' => 'Hôpital Principal de Dakar',
                'slug' => 'hopital-principal-dakar',
                'category' => 'sante',
                'category_label' => 'Santé & Soins',
                'address' => '1 Avenue Nelson Mandela, Dakar',
                'city' => 'Dakar',
                'phone' => '+221 33 839 50 50',
                'email' => 'accueil@hpd.sn',
                'description' => 'Consultations externes, bilans spécialisés, laboratoire d\'analyses et imagerie médicale.',
                'opening_hours' => '07:30 - 18:00',
                'is_active' => true,
                'active_tickets_count' => 19,
                'estimated_wait_time' => 25,
            ],
            [
                'name' => 'Senelec Agence Médina',
                'slug' => 'senelec-agence-medina',
                'category' => 'administration',
                'category_label' => 'Service Public',
                'address' => 'Avenue Blaise Diagne x Rue 11, Médina',
                'city' => 'Dakar',
                'phone' => '+221 33 867 66 66',
                'email' => 'service.client@senelec.sn',
                'description' => 'Règlements de factures, demandes de raccordement, compteurs Woyofal et réclamations.',
                'opening_hours' => '08:00 - 16:00',
                'is_active' => true,
                'active_tickets_count' => 14,
                'estimated_wait_time' => 18,
            ],
            [
                'name' => 'Dakar Dem Dikk Terminus Liberté 5',
                'slug' => 'ddd-terminus-liberte-5',
                'category' => 'transport',
                'category_label' => 'Transport',
                'address' => 'Rond-point Liberté 5, Dieuppeul-Derklé',
                'city' => 'Dakar',
                'phone' => '+221 33 824 24 24',
                'email' => 'contact@demdikk.sn',
                'description' => 'Abonnements usagers, cartes Liberté, information réseaux et billetterie interurbaine.',
                'opening_hours' => '07:00 - 19:00',
                'is_active' => true,
                'active_tickets_count' => 5,
                'estimated_wait_time' => 9,
            ],
            [
                'name' => 'Université Cheikh Anta Diop (UCAD) - Scolarité',
                'slug' => 'ucad-scolarite-centrale',
                'category' => 'education',
                'category_label' => 'Éducation',
                'address' => 'Avenue Cheikh Anta Diop, Fann',
                'city' => 'Dakar',
                'phone' => '+221 33 825 05 30',
                'email' => 'scolarite@ucad.edu.sn',
                'description' => 'Inscriptions administratives, délivrance d\'attestations, relevés de notes et diplômes.',
                'opening_hours' => '08:00 - 15:30',
                'is_active' => true,
                'active_tickets_count' => 22,
                'estimated_wait_time' => 30,
            ],
            [
                'name' => 'Sonatel Agence Almadies',
                'slug' => 'sonatel-agence-almadies',
                'category' => 'commerce',
                'category_label' => 'Commerces & Télécoms',
                'address' => 'Route des Almadies, en face King Fahd Palace',
                'city' => 'Dakar',
                'phone' => '+221 33 839 20 00',
                'email' => 'orange@orange-sonatel.com',
                'description' => 'Abonnements fibre optique, services Orange Money, remplacement de SIM et support mobile.',
                'opening_hours' => '08:30 - 17:30',
                'is_active' => true,
                'active_tickets_count' => 6,
                'estimated_wait_time' => 10,
            ],
        ];

        foreach ($organizations as $data) {
            Organization::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
    }
}
