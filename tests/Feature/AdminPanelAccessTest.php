<?php

namespace Tests\Feature;

use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_standard_user_can_access_filament_admin_panel(): void
    {
        $user = User::factory()->create([
            'type' => 'human',
        ]);

        $panel = Filament::getPanel('admin');

        $this->assertTrue($user->canAccessPanel($panel));

        $this->actingAs($user)
            ->get('/admin')
            ->assertOk();
    }

    public function test_agent_user_is_denied_access_to_filament_admin_panel(): void
    {
        $agent = User::factory()->create([
            'type' => 'agent',
        ]);

        $panel = Filament::getPanel('admin');

        $this->assertTrue($agent->isAgent());
        $this->assertFalse($agent->canAccessPanel($panel));

        $this->actingAs($agent)
            ->get('/admin')
            ->assertForbidden();
    }
}
