<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_with_valid_data(): void
    {
        $uniqueEmail = 'test_' . uniqid() . '@gmail.com';
        $payload = [
            'name' => 'Tester User',
            'email' => $uniqueEmail,
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ];

        $response = $this->postJson('/api/auth/register', $payload);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'user' => ['id', 'name', 'email', 'role', 'poin_reward'],
                    'token',
                    'token_type',
                ],
            ])
            ->assertJsonPath('data.user.role', 'pelanggan');

        $this->assertDatabaseHas('users', [
            'email' => $uniqueEmail,
            'role' => 'pelanggan',
        ]);
    }

    public function test_user_cannot_register_with_weak_password(): void
    {
        $payload = [
            'name' => 'Weak Pass User',
            'email' => 'weak_' . uniqid() . '@gmail.com',
            'password' => '123',
            'password_confirmation' => '123',
        ];

        $response = $this->postJson('/api/auth/register', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }

    public function test_user_can_login_and_logout(): void
    {
        $uniqueEmail = 'login_' . uniqid() . '@gmail.com';
        $password = 'Secret123!';

        $this->postJson('/api/auth/register', [
            'name' => 'Login User',
            'email' => $uniqueEmail,
            'password' => $password,
            'password_confirmation' => $password,
        ])->assertStatus(201);

        $loginResponse = $this->postJson('/api/auth/login', [
            'email' => $uniqueEmail,
            'password' => $password,
        ]);

        $loginResponse->assertStatus(200);
        $token = $loginResponse->json('data.token');

        // Test Me endpoint
        $meResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/auth/me');
        $meResponse->assertStatus(200);

        // Test Logout endpoint
        $logoutResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/auth/logout');
        $logoutResponse->assertStatus(200);

        // Reset auth cached state for next request in test
        $this->app['auth']->forgetGuards();

        // Test Me endpoint after logout (should fail)
        $meAfterLogout = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/auth/me');
        $meAfterLogout->assertStatus(401);
    }
}
