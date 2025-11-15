<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModulesAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_access_all_modules()
    {
        $user = User::factory()->create();

        $pages = [
            route('panel.principal'),
            route('clientes.index'),
            route('ventas.index'),
            route('reportes.index'),
            route('ganadores.index'),
        ];

        foreach ($pages as $page) {
            $response = $this->actingAs($user)->get($page);
            $response->assertStatus(200);
        }
    }
}
