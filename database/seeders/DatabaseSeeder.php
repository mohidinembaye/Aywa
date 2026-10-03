<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Utilisateur de test initial
        if (!User::where('email', 'test@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }

        // Seeder socle organisations s'il est présent
        if (class_exists(OrganizationSeeder::class)) {
            $this->call(OrganizationSeeder::class);
        }

        // Auto-découverte et exécution des seeders modulaires
        $this->runModuleSeeders();
    }

    /**
     * Découvre et exécute dynamiquement les seeders situés dans database/seeders/Modules/
     */
    protected function runModuleSeeders(): void
    {
        $modulesPath = database_path('seeders/Modules');

        if (!File::isDirectory($modulesPath)) {
            return;
        }

        $files = File::files($modulesPath);

        foreach ($files as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }

            require_once $file->getRealPath();

            $className = 'Database\\Seeders\\Modules\\' . $file->getFilenameWithoutExtension();

            if (class_exists($className) && is_subclass_of($className, Seeder::class)) {
                $this->command?->info("Exécution du seeder modulaire : {$className}");
                $this->call($className);
            }
        }
    }
}
