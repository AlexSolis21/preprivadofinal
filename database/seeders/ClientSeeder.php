<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('email', 'prueba@lasuerte.local')->first();

        if (! $user) {
            // nothing to seed if user not found
            return;
        }

        $clients = [
            [
                'first_name' => 'Ana',
                'last_name' => 'García',
                'email' => 'ana.garcia@example.com',
                'phone' => '555-1234',
                'birth_date' => '1990-05-12',
                'address' => 'Calle Falsa 123, Ciudad',
            ],
            [
                'first_name' => 'Luis',
                'last_name' => 'Pérez',
                'email' => 'luis.perez@example.com',
                'phone' => '555-5678',
                'birth_date' => '1985-11-02',
                'address' => 'Avenida Siempre Viva 742',
            ],
        ];

        foreach ($clients as $c) {
            Client::firstOrCreate(
                ['email' => $c['email'], 'user_id' => $user->id],
                array_merge($c, ['user_id' => $user->id])
            );
        }

        // Generar clientes adicionales mediante factory. Establece CLIENTS_COUNT en .env para controlar.
        $count = (int) env('CLIENTS_COUNT', 50);
        if ($count > 0) {
            // restar los ya creados para no duplicar
            $already = Client::where('user_id', $user->id)->count();
            $toCreate = max(0, $count - $already);
            if ($toCreate > 0) {
                Client::factory()->count($toCreate)->for($user)->create();
            }
        }
    }
}
