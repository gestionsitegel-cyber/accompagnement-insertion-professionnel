<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Role;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    protected $signature = 'app:create-admin 
                            {email? : L\'email de l\'administrateur} 
                            {name? : Le nom de l\'administrateur}';

    protected $description = 'Crée ou met à jour un utilisateur administrateur et lui assigne le rôle admin.';

    public function handle(): int
    {
        // 1. Récupération ou demande de l'Email
        $email = $this->argument('email');
        if (!$email) {
            $email = $this->ask("Entrez l'adresse email de l'administrateur");
        }

        // Validation basique de l'email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error("L'adresse email saisie n'est pas valide.");
            return Command::FAILURE;
        }

        // 2. Récupération ou demande du Nom
        $name = $this->argument('name');
        if (!$name) {
            $name = $this->ask("Entrez le nom de l'administrateur", "Administrateur");
        }

        // 3. Demande du Mot de passe (Saisie masquée dans le terminal)
        $password = $this->secret("Entrez le mot de passe de l'administrateur");
        
        if (empty($password)) {
            $this->error("Le mot de passe ne peut pas être vide.");
            return Command::FAILURE;
        }

        // 4. Création ou mise à jour de l'utilisateur en base de données
        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
            ]
        );

        // 5. Recherche du rôle 'admin' pré-existant en base
        $adminRole = Role::where('code', 'admin')->first();

        if (!$adminRole) {
            $this->error("Le rôle 'admin' n'existe pas dans la base de données. Veuillez exécuter la commande de génération des rôles au préalable.");
            return Command::FAILURE;
        }

        // Attachement du rôle à l'utilisateur via la table pivot
        $user->roles()->sync([$adminRole->id]);

        $this->info("Administrateur configuré et associé au rôle admin avec succès !");
        $this->line("Nom   : {$user->name}");
        $this->line("Email : {$user->email}");

        return Command::SUCCESS;
    }
}