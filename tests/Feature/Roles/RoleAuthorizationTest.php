<?php

namespace Tests\Feature\Roles;

use App\Models\Users\User;
use Database\Seeders\Roles\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    public function test_superadmin_bypasses_arbitrary_permission_check(): void
    {
        Permission::findOrCreate('manage-settings');

        $superadmin = User::factory()->withRole('superadmin')->create();

        $this->assertTrue($superadmin->can('manage-settings'));
        $this->assertTrue(Gate::forUser($superadmin)->check('manage-settings'));
    }

    public function test_admin_does_not_bypass_unassigned_permission_check(): void
    {
        Permission::findOrCreate('manage-users');

        $admin = User::factory()->withRole('admin')->create();

        $this->assertFalse($admin->can('manage-users'));
        $this->assertFalse(Gate::forUser($admin)->check('manage-users'));
    }

    public function test_user_does_not_bypass_unassigned_permission_check(): void
    {
        Permission::findOrCreate('manage-users');

        $user = User::factory()->withRole('user')->create();

        $this->assertFalse($user->can('manage-users'));
        $this->assertFalse(Gate::forUser($user)->check('manage-users'));
    }

    public function test_admin_can_access_assigned_permission(): void
    {
        $admin = User::factory()->withRole('admin')->create();

        $this->assertTrue($admin->can('manage-settings'));
    }
}
