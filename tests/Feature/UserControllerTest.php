<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;

class UserControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_get_current_user()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'api')->getJson('/api/user/getCurrent');

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'ok',
                'data' => [
                    'id' => $user->id,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'gender' => $user->gender,
                    'email' => $user->email,
                    'created_at' => $user->created_at->toJSON(), // Convertir a formato JSON
                ]
            ]);
    }

    public function test_update_basic_information()
    {
        $user = User::factory()->create();
        $newData = [
            'first_name' => $this->faker->name,
            'last_name' => $this->faker->name,
            'email' => $this->faker->safeEmail,
            'gender' => "male",
        ];

        $response = $this->actingAs($user, 'api')->postJson('/api/user/profile/update', $newData);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'ok',
                'message' => 'Actualizado exitosamente',
            ]);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'last_name' => $newData['last_name'],
            'first_name' => $newData['first_name'],
            'email' => $newData['email'],
            'gender' => $newData['gender'],
        ]);
    }

    public function test_update_password_fail()
    {
        $user = User::factory()->create([
            'password' => Hash::make('old_password')
        ]);

        $response = $this->actingAs($user, 'api')->postJson('/api/user/change/password', [
            'password' => 'old_password',
            'password_confirmation' => 'old_password',
            'newPassword' => 'new_password'
        ]);


        $response->assertStatus(422)
        ->assertJson([
            'statusText' => [
                'newPassword' => [
                    'la nueva contraseña debe ser confirmada'
                ]
            ]
        ]);



        //$this->assertTrue(Hash::check('new_password', $user->fresh()->password));
    }
    public function test_update_password()
    {
        $user = User::factory()->create([
            'password' => Hash::make('old_password')
        ]);

        $response = $this->actingAs($user, 'api')->postJson('/api/user/change/password', [
            'password' => 'old_password',
            'password_confirmation' => 'new_password',
            'newPassword' => 'new_password'
        ]);

        $response->assertStatus(200)
        ->assertJson([
            'status' => 'ok',
            'message' => 'Actualizado exitosamente',
        ]);
        $this->assertTrue(Hash::check('new_password', $user->fresh()->password));
    }
}
