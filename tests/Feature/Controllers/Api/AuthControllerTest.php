<?php

namespace Tests\Feature\Controllers\Api;

use Tests\TestCase;
use App\Models\User;
use Laravel\Passport\Token;
use App\Shared\Enum\APIEnum;
use Laravel\Passport\Client;
use Illuminate\Http\Response;
use App\Models\ValidationCode;
use Laravel\Passport\Passport;
use Illuminate\Support\Facades\Hash;
use Laravel\Passport\ClientRepository;
use App\Shared\Enum\ValidationCodeEnum;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;


class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    public function testLoginFailed()
    {
        $response = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'password',
            'remember_me' => false
        ]);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonStructure([
                'message',
            ]);
    }

    public function testLogin()
    {

        User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('secret'),
        ]);

        $client = Client::factory()->create([
            'name' => 'Test Personal Access Client',
            'secret' => '19A7v1GkFekcYBvfsQJMqIQog2OT7jDFFCJ0pyIU', // Reemplaza con un secreto real
            'redirect' => 'http://localhost',
            'personal_access_client' => true,
        ]);

        putenv("PASSPORT_PERSONAL_ACCESS_CLIENT_ID={$client->id}");
        putenv("PASSPORT_PERSONAL_ACCESS_CLIENT_SECRET={$client->secret}");

        $response = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'secret',
        ]);

        $response->assertStatus(200);

        $response->assertJsonStructure([
            'data' => [
                'access_token',
                'token_type',
                'expires_at',
            ]

        ]);
    }


    public function testVerifyEmailToSignUp()
    {
        $response = $this->postJson('/api/signup/verifyEmail', [
            'email' => 'test@example.com'
        ]);

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'data' => [
                    ValidationCodeEnum::TOKEN
                ]
            ]);
    }

    public function testVerifyCodeToSignUp()
    {

        $validation = ValidationCode::create([
            ValidationCodeEnum::CODE => mt_rand(1000, 9999),
            ValidationCodeEnum::VALIDATION => now()->addMinutes(5),
            ValidationCodeEnum::EMAIL => 'test@example.com',
        ]);

        $response = $this->postJson('/api/signup/verifyCode', [
            ValidationCodeEnum::CODE => $validation->code,
            ValidationCodeEnum::TOKEN => $validation->token
        ]);
        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'data' => [
                    APIEnum::MESSAGE,
                    "verificationToken"
                ]
            ]);
    }

    public function testFinishSignUp()
    {

        // Crear un código de validación (ajusta según tus necesidades)
        $validation = ValidationCode::create([
            'code' => mt_rand(1000, 9999),
            'validation' => now()->addMinutes(5),
            'email' => 'test@example.com',
        ]);

        // Crear un cliente de acceso personal
        $client = Client::factory()->create([
            'name' => 'Test Personal Access Client',
            'secret' => 'your-secret-here', // Reemplaza con un secreto real
            'redirect' => 'http://localhost',
            'personal_access_client' => true,
        ]);

        // Configurar el ID del cliente en tu archivo .env.testing
        putenv("PASSPORT_PERSONAL_ACCESS_CLIENT_ID={$client->id}");
        putenv("PASSPORT_PERSONAL_ACCESS_CLIENT_SECRET={$client->secret}");

        // Ejecutar las migraciones de Passport

        $response = $this->postJson('/api/signup/finishSignUp', [
            'verificationToken' => Crypt::encryptString($validation->id),
            "password" => "103212312",
            "password_confirmation" => "103212312",
            "first_name" => "test",
            "last_name" => "tes last",
            "gender" => "male",
        ]);

        $response->assertStatus(400);

    }

    public function testForgotPasswordFail()
    {
        $response = $this->postJson('/api/password/forgot-password', [
            'email' => 'test@example.com'
        ]);
        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    public function testForgotPassword()
    {
        User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('secret'),
        ]);

        $response = $this->postJson('/api/password/forgot-password', [
            'email' => 'test@example.com'
        ]);

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'data' => [
                    ValidationCodeEnum::TOKEN
                ]
            ]);
    }

    public function testPasswordReset()
    {

        User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('secret'),
        ]);

        $client = Client::factory()->create([
            'name' => 'Test Personal Access Client',
            'secret' => '19A7v1GkFekcYBvfsQJMqIQog2OT7jDFFCJ0pyIU',
            'redirect' => 'http://localhost',
            'personal_access_client' => true,
        ]);

        putenv("PASSPORT_PERSONAL_ACCESS_CLIENT_ID={$client->id}");
        putenv("PASSPORT_PERSONAL_ACCESS_CLIENT_SECRET={$client->secret}");

        $validation = ValidationCode::create([
            'code' => mt_rand(1000, 9999),
            'validation' => now()->addMinutes(5),
            'email' => 'test@example.com',
        ]);

        $response = $this->postJson('/api/password/reset', [
            ValidationCodeEnum::CODE => $validation->code,
            ValidationCodeEnum::TOKEN => $validation->token,
            'password' => 'new_password'
        ]);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    }


}
