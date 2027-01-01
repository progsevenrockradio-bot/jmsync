<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_requires_a_token(): void
    {
        $this->getJson('/api/v1/me')->assertUnauthorized();
    }

    public function test_token_can_read_its_identity(): void
    {
        $user = User::factory()->create(['type' => 'agent']);
        $token = $user->createApiToken('test', ['posts:read']);
        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/me')
            ->assertOk()
            ->assertJsonPath('user.type', 'agent')
            ->assertJsonPath('abilities.0', 'posts:read');
    }

    public function test_ability_middleware_blocks_ungranted_actions(): void
    {
        $user = User::factory()->create(['type' => 'agent']);
        $token = $user->createApiToken('read-only', ['posts:read']);
        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/categories')
            ->assertForbidden();
    }
}
