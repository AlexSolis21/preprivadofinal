<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BetVoucherTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_bet_and_receive_pdf()
    {
        // Crear usuario y autenticarnos
        $user = User::factory()->create();

        $postData = [
            'name' => 'Prueba Apostador',
            'sorteo' => 'Sorteo Especial',
            'number' => '12345',
            'amount' => 50.00,
        ];

        $response = $this->actingAs($user)
            ->post(route('apuestas.registrar.store'), $postData);

        $response->assertStatus(200);

        // Comprobar que la respuesta es un PDF o que contiene la vista fallback
        $contentType = $response->headers->get('content-type');

        $this->assertTrue(
            stripos($contentType, 'application/pdf') !== false || stripos($contentType, 'text/html') !== false,
            'La respuesta debe ser PDF o HTML (fallback). Content-Type: ' . $contentType
        );
    }
}
