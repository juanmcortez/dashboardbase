<?php

namespace Database\Seeders\Roles;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['superadmin', 'admin', 'user'] as $role) {
            Role::findOrCreate($role);
        }

        $permission = Permission::findOrCreate('manage-settings');

        Role::findByName('admin')->givePermissionTo($permission);
    }
}
