<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer l'utilisateur admin
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'role' => 'admin', // Utiliser 'role' au lieu de 'is_admin'
            ]
        );

        // Mettre à jour l'utilisateur existant avec l'ID 1 pour être admin
        $existingAdmin = User::find(1);
        if ($existingAdmin) {
            $existingAdmin->update(['role' => 'admin']);
        }

        // S'assurer que tous les autres utilisateurs ont le rôle 'user'
        User::where('role', '!=', 'admin')->update(['role' => 'user']);
    }
}