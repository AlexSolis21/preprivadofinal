<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Resetear/actualizar credenciales del usuario demo — EJECUTAR migrate:fresh --seed para aplicar
        User::updateOrCreate(
            ['email' => 'admin@lasuerte.local'],
            [
                'name' => 'Admin Demo',
                'password' => Hash::make('LaSuerte!2025'),
            ]
        );
    }
}
