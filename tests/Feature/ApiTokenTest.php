<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTokenTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.api.token' => 'token-uji-123']);
    }

    public function test_route_check_tetap_publik(): void
    {
        $this->getJson('/api/check')
            ->assertOk()
            ->assertJson(['message' => 'API route works']);
    }

    public function test_products_tanpa_token_ditolak_401(): void
    {
        $this->getJson('/api/products')
            ->assertStatus(401)
            ->assertJson(['success' => false]);
    }

    public function test_products_dengan_token_salah_ditolak_401(): void
    {
        $this->withToken('token-salah')
            ->getJson('/api/products')
            ->assertStatus(401);
    }

    public function test_products_dengan_bearer_token_benar_berhasil(): void
    {
        $this->withToken('token-uji-123')
            ->getJson('/api/products')
            ->assertOk()
            ->assertJson(['success' => true]);
    }

    public function test_semua_ditolak_jika_token_server_kosong(): void
    {
        config(['services.api.token' => '']);

        $this->getJson('/api/products')->assertStatus(401);
    }
}
