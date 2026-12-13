<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $admin = Role::create(['name' => 'admin']);
        $user = Role::create(['name' => 'user']);

        foreach (['movie', 'cinema', 'hall', 'city', 'schedule'] as $entity) {
            $view = Permission::create(['name' => "view $entity"]);
            $manage = Permission::create(['name' => "manage $entity"]);
            $user->givePermissionTo($view);
            $admin->givePermissionTo($view, $manage);
        }
    }
}
