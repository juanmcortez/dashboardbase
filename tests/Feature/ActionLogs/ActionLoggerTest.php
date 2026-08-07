<?php

namespace Tests\Feature\ActionLogs;

use App\Models\ActionLogs\ActionLog;
use App\Models\Demographics\Demographics;
use App\Models\Users\User;
use App\Services\ActionLogs\ActionLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActionLoggerTest extends TestCase
{
    use RefreshDatabase;

    public function test_logs_action_with_authenticated_actor(): void
    {
        $user = User::factory()->create();
        $demographics = Demographics::factory()->forUser($user)->create();

        $this->actingAs($user);

        ActionLogger::log('demographics.updated', $demographics, ['field' => 'first_name']);

        $this->assertDatabaseCount('action_logs', 1);
        $this->assertDatabaseHas('action_logs', [
            'actor_id' => $user->id,
            'action' => 'demographics.updated',
            'subject_type' => Demographics::class,
            'subject_id' => $demographics->id,
            'ip_address' => '127.0.0.1',
        ]);

        $log = ActionLog::first();
        $this->assertSame(['field' => 'first_name'], $log->properties);
        $this->assertNotNull($log->created_at);
    }

    public function test_logs_action_without_subject(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        ActionLogger::log('user.logout');

        $this->assertDatabaseHas('action_logs', [
            'actor_id' => $user->id,
            'action' => 'user.logout',
            'subject_type' => null,
            'subject_id' => null,
        ]);
    }

    public function test_logs_null_actor_when_unauthenticated(): void
    {
        ActionLogger::log('system.maintenance');

        $this->assertDatabaseHas('action_logs', [
            'actor_id' => null,
            'action' => 'system.maintenance',
        ]);
    }

    public function test_captures_request_metadata(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withServerVariables(['REMOTE_ADDR' => '203.0.113.10'])
            ->withHeaders(['User-Agent' => 'DashboardBase/TestAgent'])
            ->get('/');

        ActionLogger::log('page.viewed');

        $this->assertDatabaseHas('action_logs', [
            'actor_id' => $user->id,
            'action' => 'page.viewed',
            'ip_address' => '203.0.113.10',
            'user_agent' => 'DashboardBase/TestAgent',
        ]);
    }
}
