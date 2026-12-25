<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DecartTryOnTest extends TestCase
{
    public function test_status_reports_disabled_without_api_key(): void
    {
        config(['services.decart.key' => null]);

        $this->getJson(route('tryon.decart.status'))
            ->assertOk()
            ->assertJson(['enabled' => false]);
    }

    public function test_token_returns_503_without_api_key(): void
    {
        config(['services.decart.key' => null]);

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
            ->postJson(route('tryon.decart.token'))
            ->assertStatus(503);
    }

    public function test_token_is_minted_without_leaking_permanent_key(): void
    {
        config(['services.decart.key' => 'dct_secret_permanent']);

        Http::fake([
            'api.decart.ai/v1/client/tokens' => Http::response(['apiKey' => 'ek_short_lived', 'token' => 'jwt'], 200),
        ]);

        $response = $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
            ->postJson(route('tryon.decart.token'));

        $response->assertOk()->assertJson(['apiKey' => 'ek_short_lived']);
        $this->assertStringNotContainsString('dct_secret_permanent', $response->getContent());

        Http::assertSent(fn ($req) => $req->hasHeader('X-API-KEY', 'dct_secret_permanent'));
    }
}
