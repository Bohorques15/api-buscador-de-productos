<?php

namespace Tests\Feature\Controllers\Api;

use App\Models\User;
use App\Models\Favorite;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Laravel\Passport\Client;

class FavoriteControllerTest extends TestCase
{
    use RefreshDatabase;

    public function testGetFavorites()
    {

        $user = User::factory()->create();
        $token = $user->createToken('TestToken')->accessToken;
        \Log::info($token);

        $this->actingAs($user);

        $favorites = Favorite::factory(5);

        $response = $this->actingAs($user)
            ->getJson('/api/favorites');

        $response->assertStatus(200)
            ->assertJsonCount(5, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'user_id',
                        'enterprise_id',
                        // Agrega aquí otras propiedades que esperas en la respuesta
                    ]
                ]
            ]);
    }

    public function testToggleFavorite()
    {
        $user = User::factory()->create();
        $enterpriseId = 1;

        $response = $this->actingAs($user)
            ->postJson('/api/favorites/toggle', [
                'enterprise_id' => $enterpriseId
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Success: Updated'
            ]);
    }
}
