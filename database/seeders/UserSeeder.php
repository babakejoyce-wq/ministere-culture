<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Compte administrateur de DÉMONSTRATION (projet pédagogique).
        // Identifiants à mettre dans le README. Ne jamais réutiliser ce mot de passe ailleurs.
        $admin = User::firstOrNew(['email' => 'admin@culture-creative.test']);
        $admin->forceFill([
            'name' => 'Administrateur',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ])->save();
    }
}
