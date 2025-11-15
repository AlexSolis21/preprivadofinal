<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_dashboard()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('panel.principal'));

        $response->assertStatus(200);
        $response->assertSee('Panel Principal');
        $response->assertSee('Apuestas del Día');
    }
}
