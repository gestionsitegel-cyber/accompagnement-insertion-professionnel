<?php

namespace App\Console\Commands;

use App\Models\Role;
use Illuminate\Console\Command;

class GenerateRoles extends Command
{
    protected $signature = 'app:generate-roles';

    protected $description = 'Crée automatiquement tous les rôles de base de la plateforme (admin, coach, etc.).';

    public function handle(): int
    {
        $roles = [
            [
                'code' => 'admin',
                'name' => 'Administrateur',
                'description' => 'Rôle administrateur global de la plateforme',
            ],
            [
                'code' => 'coach',
                'name' => 'Coach',
                'description' => 'Rôle coach pour l’accompagnement et le suivi des bénéficiaires',
            ],
            // Tu pourras rajouter d'autres rôles ici si nécessaire
        ];

        foreach ($roles as $roleData) {
            Role::firstOrCreate(
                ['code' => $roleData['code']],
                [
                    'name' => $roleData['name'],
                    'description' => $roleData['description'],
                ]
            );
            $this->line("Rôle [<comment>{$roleData['code']}</comment>] vérifié / créé avec succès.");
        }

        $this->info("Tous les rôles de la plateforme ont été initialisés avec succès !");

        return Command::SUCCESS;
    }
}