<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\Permissions;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        Permissions::syncToDatabase();

        Permission::query()
            ->whereNotIn('name', Permissions::all())
            ->each(fn (Permission $permission) => $permission->delete());

        $superadmin = Role::firstOrCreate([
            'name' => Permissions::SUPERADMIN_ROLE,
            'guard_name' => 'web',
        ]);

        $superadmin->syncPermissions(Permissions::all());

        $adminEmail = env('ADMIN_EMAIL', 'superadmin@smartsavings.tech');

        $admin = User::query()->where('email', $adminEmail)->first()
            ?? User::query()->where('email', 'admin@gmail.com')->first();

        if ($admin) {
            $admin->syncRoles([Permissions::SUPERADMIN_ROLE]);
        }
    }
}
