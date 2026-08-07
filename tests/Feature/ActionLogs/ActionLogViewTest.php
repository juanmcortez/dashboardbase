<?php

namespace Tests\Feature\ActionLogs;

use App\Models\ActionLogs\ActionLog;
use App\Models\Users\User;
use Database\Factories\ActionLogs\ActionLogFactory;
use Database\Seeders\Roles\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActionLogViewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    public function test_guests_cannot_view_action_logs(): void
    {
        $this->get(route('admin.action-logs.index'))->assertRedirect(route('login'));
    }

    public function test_regular_users_cannot_view_action_logs(): void
    {
        $user = User::factory()->withRole('user')->create();

        $this->actingAs($user)
            ->get(route('admin.action-logs.index'))
            ->assertForbidden();
    }

    public function test_admins_cannot_view_action_logs(): void
    {
        $admin = User::factory()->withRole('admin')->create();

        $this->actingAs($admin)
            ->get(route('admin.action-logs.index'))
            ->assertForbidden();
    }

    public function test_superadmin_can_view_action_logs(): void
    {
        $superadmin = User::factory()->withRole('superadmin')->create();
        $actor = User::factory()->create(['username' => 'actoruser']);

        ActionLog::factory()->forActor($actor)->create([
            'action' => 'auth.login',
        ]);

        $this->actingAs($superadmin)
            ->get(route('admin.action-logs.index'))
            ->assertOk()
            ->assertSee(__('Action logs'))
            ->assertSee('auth.login')
            ->assertSee('actoruser');
    }

    public function test_action_logs_are_paginated(): void
    {
        $superadmin = User::factory()->withRole('superadmin')->create();

        ActionLogFactory::new()->count(26)->create();

        $response = $this->actingAs($superadmin)->get(route('admin.action-logs.index'));

        $response->assertOk();
        $this->assertCount(25, $response->viewData('logs'));
    }

    public function test_profile_page_shows_action_logs_link_for_superadmin_only(): void
    {
        $superadmin = User::factory()->withRole('superadmin')->create();
        $admin = User::factory()->withRole('admin')->create();

        $this->actingAs($superadmin)
            ->get(route('profile.edit'))
            ->assertSee(__('Action logs'));

        $this->actingAs($admin)
            ->get(route('profile.edit'))
            ->assertDontSee(__('Action logs'));
    }
}
