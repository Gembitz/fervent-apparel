<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WebAuthTest extends TestCase
{
    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Masuk ke Akun Anda');
        $response->assertSee('name="email"', false);
        $response->assertSee('name="password"', false);
    }

    public function test_user_can_login_via_web_form(): void
    {
        $email = 'web_' . uniqid() . '@example.com';
        $password = 'Secret123!';

        $user = User::create([
            'name' => 'Web Tester',
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'pelanggan',
        ]);

        $response = $this->post('/login', [
            'email' => $email,
            'password' => $password,
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_cannot_login_with_invalid_password(): void
    {
        $email = 'wrong_' . uniqid() . '@example.com';

        User::create([
            'name' => 'Wrong Password User',
            'email' => $email,
            'password' => Hash::make('CorrectPass123!'),
            'role' => 'pelanggan',
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => $email,
            'password' => 'WrongPassword!',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::create([
            'name' => 'Logout User',
            'email' => 'logout_' . uniqid() . '@example.com',
            'password' => Hash::make('Secret123!'),
            'role' => 'pelanggan',
        ]);

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
