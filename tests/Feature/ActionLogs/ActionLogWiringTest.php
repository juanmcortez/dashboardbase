<?php

namespace Tests\Feature\ActionLogs;

use App\Models\ActionLogs\ActionLog;
use App\Models\Settings\AppSetting;
use App\Models\Users\User;
use Database\Seeders\Roles\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ActionLogWiringTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    public function test_login_is_logged(): void
    {
        $user = User::factory()->create(['password' => 'password']);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/');

        $this->assertDatabaseCount('action_logs', 1);
        $this->assertDatabaseHas('action_logs', [
            'actor_id' => $user->id,
            'action' => 'auth.login',
            'subject_type' => User::class,
            'subject_id' => $user->id,
        ]);
    }

    public function test_logout_is_logged(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('logout'));

        $this->assertDatabaseCount('action_logs', 1);
        $this->assertDatabaseHas('action_logs', [
            'actor_id' => $user->id,
            'action' => 'auth.logout',
            'subject_type' => User::class,
            'subject_id' => $user->id,
        ]);
    }

    public function test_profile_update_is_logged(): void
    {
        $user = User::factory()->create();
        $user->demographics()->create();

        $this->actingAs($user)->patch(route('profile.update'), [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'birthdate' => '1990-05-15',
            'line1' => '123 Main St',
            'city' => 'Springfield',
            'state' => 'IL',
            'postal_code' => '62701',
            'country' => 'US',
            'country_code' => '+1',
            'number' => '5551234567',
            'type' => 'mobile',
        ]);

        $this->assertDatabaseHas('action_logs', [
            'actor_id' => $user->id,
            'action' => 'profile.updated',
        ]);
    }

    public function test_password_update_is_logged(): void
    {
        $user = User::factory()->create(['password' => 'password']);

        $this->actingAs($user)->put(route('user-password.update'), [
            'current_password' => 'password',
            'password' => 'new-secure-password',
            'password_confirmation' => 'new-secure-password',
        ]);

        $this->assertDatabaseHas('action_logs', [
            'actor_id' => $user->id,
            'action' => 'user.password.updated',
            'subject_type' => User::class,
            'subject_id' => $user->id,
        ]);
    }

    public function test_password_reset_request_is_logged(): void
    {
        Notification::fake();

        $user = User::factory()->create(['email' => 'reset@example.com']);

        $this->post('/forgot-password', [
            'email' => 'reset@example.com',
        ]);

        $this->assertDatabaseHas('action_logs', [
            'action' => 'user.password.reset_requested',
            'subject_type' => User::class,
            'subject_id' => $user->id,
        ]);
    }

    public function test_two_factor_enable_is_logged(): void
    {
        $user = User::factory()->create(['password' => 'password']);

        $this->actingAs($user)->post(route('password.confirm.store'), [
            'password' => 'password',
        ]);

        $this->actingAs($user)->post(route('two-factor.enable'));

        $this->assertDatabaseHas('action_logs', [
            'actor_id' => $user->id,
            'action' => 'user.two_factor.enabled',
            'subject_type' => User::class,
            'subject_id' => $user->id,
        ]);
    }

    public function test_two_factor_disable_is_logged(): void
    {
        $user = User::factory()->create(['password' => 'password']);

        $this->actingAs($user)->post(route('password.confirm.store'), [
            'password' => 'password',
        ]);

        $this->actingAs($user)->post(route('two-factor.enable'));
        $this->actingAs($user)->delete(route('two-factor.disable'));

        $this->assertDatabaseHas('action_logs', [
            'actor_id' => $user->id,
            'action' => 'user.two_factor.disabled',
            'subject_type' => User::class,
            'subject_id' => $user->id,
        ]);
    }

    public function test_app_setting_crud_actions_are_logged(): void
    {
        $admin = User::factory()->withRole('admin')->create();

        $this->actingAs($admin)->post(route('admin.settings.store'), [
            'key' => 'site_name',
            'value' => 'Dashboard',
            'type' => 'string',
            'is_overridable' => '1',
        ]);

        $setting = AppSetting::query()->where('key', 'site_name')->first();

        $this->assertDatabaseHas('action_logs', [
            'actor_id' => $admin->id,
            'action' => 'app_setting.created',
            'subject_type' => AppSetting::class,
            'subject_id' => $setting->id,
        ]);

        $this->actingAs($admin)->patch(route('admin.settings.update', $setting), [
            'key' => 'site_name',
            'value' => 'Dashboard Base',
            'type' => 'string',
            'is_overridable' => '1',
        ]);

        $this->assertDatabaseHas('action_logs', [
            'actor_id' => $admin->id,
            'action' => 'app_setting.updated',
            'subject_type' => AppSetting::class,
            'subject_id' => $setting->id,
        ]);

        $this->actingAs($admin)->delete(route('admin.settings.destroy', $setting));

        $this->assertDatabaseHas('action_logs', [
            'actor_id' => $admin->id,
            'action' => 'app_setting.deleted',
            'subject_type' => AppSetting::class,
            'subject_id' => $setting->id,
        ]);
    }

    public function test_user_settings_update_is_logged(): void
    {
        $user = User::factory()->create();

        AppSetting::factory()->create([
            'key' => 'theme',
            'value' => 'dark',
            'type' => 'string',
            'is_overridable' => true,
        ]);

        $this->actingAs($user)->patch(route('settings.update'), [
            'settings' => [
                'theme' => 'light',
            ],
        ]);

        $log = ActionLog::query()
            ->where('action', 'user_settings.updated')
            ->first();

        $this->assertNotNull($log);
        $this->assertSame($user->id, $log->actor_id);
        $this->assertSame(['keys' => ['theme']], $log->properties);
    }
}
