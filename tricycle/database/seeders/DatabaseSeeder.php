<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
            // Crée un utilisateur admin par défaut
            User::firstOrCreate(
                ['email' => 'admin@example.com'],
                [
                    'name' => 'Admin',
                    'password' => Hash::make('password'), // Mot de passe par défaut 'password'
                    'is_admin' => true, // Définit cet utilisateur comme administrateur
                ]
            );

            // Crée un utilisateur normal par défaut
            User::firstOrCreate(
                ['email' => 'user@example.com'],
                [
                    'name' => 'Test User',
                    'password' => Hash::make('password'), // Mot de passe par défaut 'password'
                    'is_admin' => false, // Définit cet utilisateur comme normal
                ]
            );

            // Appelle les autres seeders
            $this->call([
                CategorySeeder::class,
                ProductSeeder::class,
            ]);
        }
}