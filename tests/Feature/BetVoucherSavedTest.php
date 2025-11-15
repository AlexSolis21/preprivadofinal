<?php

namespace Tests\Feature;

use App\Models\Bet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BetVoucherSavedTest extends TestCase
{
    use RefreshDatabase;

    public function test_pdf_is_saved_and_voucher_path_recorded()
    {
    Storage::fake('public');

        $user = User::factory()->create();

        $postData = [
            'name' => 'Guardado Test',
            'sorteo' => 'Sorteo Guardado',
            'number' => '999',
            'amount' => 10,
        ];

        $response = $this->actingAs($user)
            ->post(route('apuestas.registrar.store'), $postData);

        $response->assertStatus(200);

        $bet = Bet::first();
        $this->assertNotNull($bet, 'Se debe crear la apuesta');
        $this->assertNotNull($bet->voucher_path, 'voucher_path debe haberse guardado en el modelo');

    Storage::disk('public')->assertExists($bet->voucher_path);
    }
}
