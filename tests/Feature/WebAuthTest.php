<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WebAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Masuk ke Akun Anda');
        $response->assertSee('name="email"', false);
        $response->assertSee('name="password"', false);
    }

    public function test_register_page_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertSee('Daftar Akun Baru');
        $response->assertSee('name="name"', false);
        $response->assertSee('name="email"', false);
        $response->assertSee('name="password"', false);
        $response->assertSee('name="password_confirmation"', false);
    }

    public function test_user_can_register_via_web_form_and_login(): void
    {
        $email = 'newuser_' . uniqid() . '@example.com';
        $password = 'Secret123!';

        // 1. Submit registrasi akun baru
        $registerResponse = $this->post('/register', [
            'name' => 'Jessica Pratama',
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $password,
        ]);

        $registerResponse->assertRedirect(route('verification.notice'));
        $this->assertDatabaseHas('users', [
            'email' => $email,
            'name' => 'Jessica Pratama',
        ]);

        // 2. Logout pengguna
        $this->post('/logout');
        $this->assertGuest();

        // 3. Login kembali dengan kredensial yang baru didaftarkan
        $loginResponse = $this->post('/login', [
            'email' => $email,
            'password' => $password,
        ]);

        $loginResponse->assertRedirect(route('home'));
        $this->assertAuthenticated();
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
