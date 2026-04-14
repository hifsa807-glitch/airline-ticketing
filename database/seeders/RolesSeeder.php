<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        // Permissions for airline system
        $permissions = [
            'view flights',
            'book flights',
            'manage bookings',
            'cancel bookings',
            'manage flights',
            'manage airports',
            'manage users',
            'view dashboard',
            'assign roles',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // Roles
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $staff = Role::firstOrCreate(['name' => 'staff']);
        $user  = Role::firstOrCreate(['name' => 'user']);

        // Assign permissions to roles
        $admin->givePermissionTo($permissions);

        $staff->givePermissionTo([
            'view flights',
            'book flights',
            'manage bookings',
            'cancel bookings',
            'manage flights',
            'view dashboard',
        ]);

        $user->givePermissionTo([
            'view flights',
            'book flights',
        ]);
    }
}