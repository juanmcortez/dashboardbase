<?php

namespace Tests\Feature\Settings;

use App\Models\Settings\AppSetting;
use App\Models\Settings\UserSetting;
use App\Models\Users\User;
use App\Services\Settings\SettingsResolver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserSettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_user_settings(): void
    {
        $this->get(route('settings.edit'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_overridable_settings(): void
    {
        $user = User::factory()->create();

        AppSetting::factory()->create([
            'key' => 'theme',
            'value' => 'dark',
            'type' => 'string',
            'is_overridable' => true,
            'description' => 'Color theme',
        ]);

        AppSetting::factory()->notOverridable()->create([
            'key' => 'maintenance_mode',
            'value' => '0',
            'type' => 'bool',
        ]);

        $this->actingAs($user)
            ->get(route('settings.edit'))
            ->assertOk()
            ->assertSee('theme')
            ->assertDontSee('maintenance_mode');
    }

    public function test_user_can_save_override_for_overridable_setting(): void
    {
        $user = User::factory()->create();

        AppSetting::factory()->create([
            'key' => 'theme',
            'value' => 'dark',
            'type' => 'string',
            'is_overridable' => true,
        ]);

        $response = $this->actingAs($user)->patch(route('settings.update'), [
            'settings' => [
                'theme' => 'light',
            ],
        ]);

        $response->assertRedirect(route('settings.edit'));
        $response->assertSessionHas('status', 'user-settings-updated');

        $this->assertDatabaseHas('user_settings', [
            'user_id' => $user->id,
            'key' => 'theme',
            'value' => 'light',
        ]);

        $this->assertSame('light', app(SettingsResolver::class)->get('theme', $user->id));
    }

    public function test_user_cannot_override_non_overridable_setting(): void
    {
        $user = User::factory()->create();

        AppSetting::factory()->notOverridable()->create([
            'key' => 'maintenance_mode',
            'value' => '0',
            'type' => 'bool',
        ]);

        $response = $this->actingAs($user)->patch(route('settings.update'), [
            'settings' => [
                'maintenance_mode' => '1',
            ],
        ]);

        $response->assertSessionHasErrors('settings.maintenance_mode');
        $this->assertDatabaseCount('user_settings', 0);
    }

    public function test_matching_app_default_removes_user_override(): void
    {
        $user = User::factory()->create();

        AppSetting::factory()->create([
            'key' => 'theme',
            'value' => 'dark',
            'type' => 'string',
            'is_overridable' => true,
        ]);

        UserSetting::factory()->forUser($user)->create([
            'key' => 'theme',
            'value' => 'light',
        ]);

        $response = $this->actingAs($user)->patch(route('settings.update'), [
            'settings' => [
                'theme' => 'dark',
            ],
        ]);

        $response->assertRedirect(route('settings.edit'));
        $this->assertDatabaseMissing('user_settings', [
            'user_id' => $user->id,
            'key' => 'theme',
        ]);
    }
}
