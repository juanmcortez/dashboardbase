<?php

namespace Tests\Feature\Settings;

use App\Models\Settings\AppSetting;
use App\Models\Users\User;
use Database\Seeders\Roles\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class AppSettingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    public function test_guests_cannot_access_admin_settings(): void
    {
        $this->get(route('admin.settings.index'))->assertRedirect(route('login'));
    }

    public function test_regular_users_cannot_access_admin_settings(): void
    {
        $user = User::factory()->withRole('user')->create();

        $this->actingAs($user)
            ->get(route('admin.settings.index'))
            ->assertForbidden();
    }

    public function test_admin_can_view_settings_index(): void
    {
        $admin = User::factory()->withRole('admin')->create();

        AppSetting::factory()->create(['key' => 'site_name', 'value' => 'Dashboard']);

        $this->actingAs($admin)
            ->get(route('admin.settings.index'))
            ->assertOk()
            ->assertSee('site_name');
    }

    public function test_admin_can_create_app_setting(): void
    {
        $admin = User::factory()->withRole('admin')->create();

        $response = $this->actingAs($admin)->post(route('admin.settings.store'), [
            'key' => 'site_name',
            'value' => 'Dashboard',
            'type' => 'string',
            'is_overridable' => '1',
            'description' => 'Application name',
        ]);

        $response->assertRedirect(route('admin.settings.index'));
        $response->assertSessionHas('status', 'app-setting-created');

        $this->assertDatabaseHas('app_settings', [
            'key' => 'site_name',
            'value' => 'Dashboard',
            'type' => 'string',
            'is_overridable' => true,
            'description' => 'Application name',
        ]);
    }

    public function test_admin_can_update_app_setting(): void
    {
        $admin = User::factory()->withRole('admin')->create();
        $setting = AppSetting::factory()->create([
            'key' => 'site_name',
            'value' => 'Old Name',
            'type' => 'string',
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.settings.update', $setting), [
            'key' => 'site_name',
            'value' => 'New Name',
            'type' => 'string',
            'is_overridable' => '0',
        ]);

        $response->assertRedirect(route('admin.settings.index'));
        $response->assertSessionHas('status', 'app-setting-updated');

        $this->assertDatabaseHas('app_settings', [
            'id' => $setting->id,
            'value' => 'New Name',
            'is_overridable' => false,
        ]);
    }

    public function test_admin_can_delete_app_setting(): void
    {
        $admin = User::factory()->withRole('admin')->create();
        $setting = AppSetting::factory()->create();

        $response = $this->actingAs($admin)->delete(route('admin.settings.destroy', $setting));

        $response->assertRedirect(route('admin.settings.index'));
        $response->assertSessionHas('status', 'app-setting-deleted');
        $this->assertDatabaseMissing('app_settings', ['id' => $setting->id]);
    }

    public function test_superadmin_can_access_admin_settings_without_explicit_permission(): void
    {
        Permission::query()->where('name', 'manage-settings')->delete();

        $superadmin = User::factory()->withRole('superadmin')->create();

        $this->actingAs($superadmin)
            ->get(route('admin.settings.index'))
            ->assertOk();
    }
}
